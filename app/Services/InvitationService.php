<?php

namespace App\Services;

use App\Enums\BuilderStep;
use App\Enums\InvitationStatus;
use App\Enums\SectionType;
use App\Models\ActivityLog;
use App\Models\Invitation;
use App\Models\Plan;
use App\Models\Template;
use App\Models\User;
use App\Support\Features;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * All invitation lifecycle rules live here so that web controllers (and a
 * future API) share the same behaviour.
 */
class InvitationService
{
    /** Sections that start disabled unless the template says otherwise. */
    private const DISABLED_BY_DEFAULT = [SectionType::Rsvp];

    public function __construct(
        private SlugService $slugs,
        private ActivityLogger $activity,
    ) {}

    public function create(User $user, Template $template, array $data): Invitation
    {
        return DB::transaction(function () use ($user, $template, $data) {
            $invitation = new Invitation($data);
            $invitation->user_id = $user->id;
            $invitation->template_id = $template->id;
            // With plan limits off (managed service) invitations carry no plan: every feature is on.
            $invitation->plan_id = Features::planLimits() ? Plan::where('code', 'free')->value('id') : null;
            $invitation->timezone = config('nimantran.invitations.default_timezone');
            $invitation->status = InvitationStatus::Draft;
            $invitation->slug = $this->slugs->suggest(
                $data['bride_name'] ?? $data['bride_name_mr'] ?? null,
                $data['groom_name'] ?? $data['groom_name_mr'] ?? null,
            );
            $invitation->builder_step = BuilderStep::Couple->number();
            $invitation->save();

            $this->syncSections($invitation, $template);

            $this->activity->log('invitation.created', $invitation, [
                'slug' => $invitation->slug,
                'template' => $template->key,
            ]);

            return $invitation;
        });
    }

    public function update(Invitation $invitation, array $data): Invitation
    {
        $invitation->fill($data);
        $changed = array_keys($invitation->getDirty());
        $invitation->save();

        if ($changed !== []) {
            $this->logUpdate($invitation, $changed);
        }

        return $invitation;
    }

    public function changeTemplate(Invitation $invitation, Template $template): Invitation
    {
        if ($invitation->template_id === $template->id) {
            return $invitation;
        }

        DB::transaction(function () use ($invitation, $template) {
            $from = $invitation->template?->key;
            $invitation->template_id = $template->id;
            $invitation->save();
            $invitation->setRelation('template', $template);

            $this->syncSections($invitation, $template);
            $this->activity->log('invitation.template_changed', $invitation, ['from' => $from, 'to' => $template->key]);
        });

        return $invitation;
    }

    /**
     * Save palette + section visibility/order from the Design step.
     * The hero section is always kept enabled (an invitation needs its cover).
     *
     * @param  list<array{type: SectionType, enabled: bool}>  $sections
     */
    public function updateDesign(Invitation $invitation, string $palette, array $sections): Invitation
    {
        DB::transaction(function () use ($invitation, $palette, $sections) {
            $invitation->theme_overrides = array_merge($invitation->theme_overrides ?? [], ['palette' => $palette]);
            $invitation->save();

            $rows = $invitation->sections()->get()->keyBy(fn ($s) => $s->section_type->value);
            foreach ($sections as $position => $item) {
                // Cover always first and footer always last, whatever order was submitted.
                $order = match ($item['type']) {
                    SectionType::Hero => 0,
                    SectionType::Footer => 9999,
                    default => ($position + 1) * 10,
                };
                $rows->get($item['type']->value)?->update([
                    'sort_order' => $order,
                    'enabled' => $item['type'] === SectionType::Hero ? true : $item['enabled'],
                ]);
            }
        });

        $this->logUpdate($invitation, ['theme_overrides', 'sections']);

        return $invitation;
    }

    public function changeSlug(Invitation $invitation, string $slug): Invitation
    {
        if ($invitation->slug === $slug) {
            return $invitation;
        }

        $old = $invitation->slug;
        $invitation->slug = $slug;
        $invitation->save();

        $this->activity->log('invitation.slug_changed', $invitation, ['from' => $old, 'to' => $slug]);

        return $invitation;
    }

    /** Remember the furthest builder step the customer reached (for progress UI). */
    public function markStepReached(Invitation $invitation, BuilderStep $step): void
    {
        if ($step->number() > $invitation->builder_step) {
            $invitation->forceFill(['builder_step' => $step->number()])->saveQuietly();
        }
    }

    /**
     * Human-readable reasons why the invitation cannot be published yet.
     *
     * @return array<string, string> field => message
     */
    public function publishProblems(Invitation $invitation): array
    {
        $problems = [];

        if (blank($invitation->bride_name_mr) && blank($invitation->bride_name)) {
            $problems['bride_name_mr'] = __('builder.publish.missing_bride');
        }
        if (blank($invitation->groom_name_mr) && blank($invitation->groom_name)) {
            $problems['groom_name_mr'] = __('builder.publish.missing_groom');
        }
        if ($invitation->wedding_at === null) {
            $problems['wedding_at'] = __('builder.publish.missing_date');
        }
        if (! $invitation->template?->is_active) {
            $problems['template_id'] = __('builder.publish.template_inactive');
        }
        if ($invitation->isSuspended()) {
            $problems['status'] = __('builder.publish.suspended');
        }
        if ($invitation->isExpired()) {
            $problems['expires_at'] = __('builder.publish.expired');
        }

        return $problems;
    }

    /**
     * @throws ValidationException when the invitation is not ready
     */
    public function publish(Invitation $invitation): Invitation
    {
        $problems = $this->publishProblems($invitation);
        if ($problems !== []) {
            throw ValidationException::withMessages($problems);
        }

        $invitation->status = InvitationStatus::Published;
        $invitation->published_at = now();

        // Expiry is fixed on first publish from the plan's validity; re-publishing
        // after an unpublish never extends it (only a paid plan change does).
        if (Features::planLimits() && $invitation->expires_at === null && ($days = $invitation->plan?->validity_days)) {
            $invitation->expires_at = now()->addDays($days);
        }

        $invitation->save();

        $this->activity->log('invitation.published', $invitation, [
            'slug' => $invitation->slug,
            'expires_at' => $invitation->expires_at?->toIso8601String(),
        ]);

        return $invitation;
    }

    public function unpublish(Invitation $invitation): Invitation
    {
        if (! $invitation->isPublished()) {
            return $invitation;
        }

        $invitation->status = InvitationStatus::Unpublished;
        $invitation->save();

        $this->activity->log('invitation.unpublished', $invitation, ['slug' => $invitation->slug]);

        return $invitation;
    }

    /** Admin: take an invitation offline (guests see the "unavailable" message). */
    public function suspend(Invitation $invitation, ?string $reason, User $admin): Invitation
    {
        $invitation->forceFill([
            'status' => InvitationStatus::Suspended,
            'suspended_at' => now(),
            'suspension_reason' => $reason,
        ])->save();

        $this->activity->log('admin.invitation_suspended', $invitation, ['slug' => $invitation->slug, 'reason' => $reason], $admin);

        return $invitation;
    }

    /** Admin: lift a suspension, restoring published state if it had been published. */
    public function unsuspend(Invitation $invitation, User $admin): Invitation
    {
        if (! $invitation->isSuspended()) {
            return $invitation;
        }

        $invitation->forceFill([
            'status' => $invitation->published_at ? InvitationStatus::Published : InvitationStatus::Draft,
            'suspended_at' => null,
            'suspension_reason' => null,
        ])->save();

        $this->activity->log('admin.invitation_unsuspended', $invitation, ['slug' => $invitation->slug], $admin);

        return $invitation;
    }

    /** Soft delete: data is kept and the slug stays reserved. */
    public function delete(Invitation $invitation): void
    {
        $invitation->delete();

        $this->activity->log('invitation.deleted', $invitation, ['slug' => $invitation->slug]);
    }

    /**
     * Ensure the invitation has one row per section type, ordered according to
     * the template (falls back to the SectionType enum order). Existing
     * enabled/disabled choices are preserved.
     */
    public function syncSections(Invitation $invitation, Template $template): void
    {
        $templateSections = $template->sections()->get()->keyBy(fn ($s) => $s->section_type->value);
        $existing = $invitation->sections()->get()->keyBy(fn ($s) => $s->section_type->value);

        foreach (SectionType::cases() as $index => $type) {
            $tpl = $templateSections->get($type->value);
            $order = $tpl?->sort_order ?? ($index + 1) * 10;

            if ($row = $existing->get($type->value)) {
                $row->update(['sort_order' => $order]);

                continue;
            }

            $invitation->sections()->create([
                'section_type' => $type,
                'enabled' => $tpl ? $tpl->is_default_enabled : ! in_array($type, self::DISABLED_BY_DEFAULT, true),
                'sort_order' => $order,
                'settings' => $tpl?->default_settings,
            ]);
        }
    }

    /** Autosave can fire often: write at most one "updated" audit entry per 10 minutes. */
    private function logUpdate(Invitation $invitation, array $changed): void
    {
        $recent = ActivityLog::where('action', 'invitation.updated')
            ->where('subject_type', $invitation->getMorphClass())
            ->where('subject_id', $invitation->id)
            ->where('created_at', '>=', now()->subMinutes(10))
            ->exists();

        if (! $recent) {
            $this->activity->log('invitation.updated', $invitation, ['fields' => $changed]);
        }
    }
}
