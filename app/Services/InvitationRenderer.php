<?php

namespace App\Services;

use App\Enums\SectionType;
use App\Models\Invitation;
use App\Support\MarathiDate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;

/**
 * Turns invitation data + its selected template into the public page.
 *
 *   Invitation data → Template (resources/views/templates/{key}) → HTML
 *
 * Templates only receive prepared data; they never query the database.
 * If a template has no view yet, the shared base template is used.
 */
class InvitationRenderer
{
    public const BASE_TEMPLATE = '_base';

    public function render(Invitation $invitation, bool $preview = false): string
    {
        $this->loadRelations($invitation);

        $key = $invitation->template->key;
        $view = View::exists("templates.{$key}.page") ? "templates.{$key}.page" : 'templates.'.self::BASE_TEMPLATE.'.page';

        return view($view, $this->viewData($invitation, $preview))->render();
    }

    /** One eager-load call for everything a template may show (no N+1). */
    public function loadRelations(Invitation $invitation): void
    {
        $invitation->loadMissing([
            'template',
            'sections',
            'events',
            'venue',
            'familyMembers',
            'galleryImages.mediaFile',
            'musicTrack.mediaFile',
            'bridePhoto', 'groomPhoto', 'couplePhoto', 'heroBackground',
        ]);
    }

    public function viewData(Invitation $invitation, bool $preview = false): array
    {
        $enabled = $invitation->sections
            ->where('enabled', true)
            ->sortBy('sort_order')
            ->map(fn ($s) => $s->section_type)
            ->values();

        $weddingAt = $invitation->wedding_at?->copy()->setTimezone($invitation->timezone);

        return [
            'invitation' => $invitation,
            'template' => $invitation->template,
            'theme' => array_merge($invitation->template->default_theme ?? [], $invitation->theme_overrides ?? []),
            'sections' => $enabled,
            'hasSection' => fn (SectionType $type) => $enabled->contains($type),
            'preview' => $preview,
            'bride' => $invitation->brideDisplayName(),
            'groom' => $invitation->groomDisplayName(),
            'weddingDate' => MarathiDate::date($weddingAt, devanagariDigits: true, withWeekday: true),
            'weddingTime' => $weddingAt && $weddingAt->format('H:i') !== '00:00' ? MarathiDate::time($weddingAt, true) : null,
            // Absolute ISO-8601 timestamp with offset, consumed by the client-side countdown.
            'weddingIso' => $weddingAt?->toIso8601String(),
            'meta' => $this->meta($invitation),
        ];
    }

    /** SEO / Open Graph values (Phase 7 extends with OG image + caching). */
    public function meta(Invitation $invitation): array
    {
        $title = $invitation->seo_title
            ?: trim($invitation->coupleTitle().' | '.($invitation->headline_mr ?: __('invitation.default_headline')));

        $description = $invitation->seo_description
            ?: Str::limit(trim(preg_replace('/\s+/u', ' ', strip_tags((string) ($invitation->message_mr ?: __('invitation.default_message'))))), 160);

        return [
            'title' => $title,
            'description' => $description,
            'canonical' => $invitation->publicUrl(),
        ];
    }
}
