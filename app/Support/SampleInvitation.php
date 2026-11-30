<?php

namespace App\Support;

use App\Enums\FamilySide;
use App\Enums\InvitationStatus;
use App\Enums\SectionType;
use App\Models\Event;
use App\Models\FamilyMember;
use App\Models\Invitation;
use App\Models\InvitationSection;
use App\Models\Template;
use App\Models\Venue;
use App\Templates\TemplateRegistry;
use Illuminate\Database\Eloquent\Collection;

/**
 * Builds an UNSAVED invitation with sample Marathi content, for the public
 * "template demo" pages. All relations are set in memory, so rendering it
 * runs no queries and never depends on (or exposes) real customer data.
 * Sample wording comes from lang/mr/site.php.
 */
final class SampleInvitation
{
    public static function make(Template $template, bool $withMedia = true): Invitation
    {
        $s = __('site.sample', [], 'mr');
        $key = $template->key;
        // Optional per-template demo settings in manifest.php: 'demo' => ['music' => 'track-name'].
        $demo = app(TemplateRegistry::class)->manifest($key)['demo'] ?? [];

        $invitation = new Invitation([
            'bride_name' => 'Nandini', 'groom_name' => 'Mahendra',
            'bride_name_mr' => $s['bride'], 'groom_name_mr' => $s['groom'],
            'bride_about_mr' => $s['bride_about'], 'groom_about_mr' => $s['groom_about'],
            'wedding_at' => now()->addMonths(2)->startOfDay()->setTime(12, 35),
            'introduction_mr' => $s['introduction'],
            'message_mr' => $s['message'],
            'shloka_mr' => $s['shloka'],
            'closing_names_mr' => $s['closing'],
        ]);
        $invitation->forceFill(['id' => 0, 'slug' => 'demo-'.$template->key, 'status' => InvitationStatus::Published]);

        $sections = $template->sections->isNotEmpty()
            ? $template->sections->map(fn ($ts) => new InvitationSection(['section_type' => $ts->section_type, 'enabled' => $ts->is_default_enabled, 'sort_order' => $ts->sort_order]))
            : collect(SectionType::cases())->map(fn ($t, $i) => new InvitationSection(['section_type' => $t, 'enabled' => $t !== SectionType::Rsvp, 'sort_order' => $i]));

        $events = collect($s['events'])->map(function ($e, $i) use ($invitation, $s) {
            $event = new Event([
                'title_mr' => $e['title'], 'icon' => $e['icon'], 'start_time' => $e['time'],
                'description_mr' => $s['event_note'], 'sort_order' => $i,
            ]);
            $event->event_date = $invitation->wedding_at->copy()->addDays($e['day_offset']);
            $event->setRelation('image', null);

            return $event;
        });

        $family = collect($s['family'])->map(fn ($f, $i) => new FamilyMember([
            'side' => FamilySide::from($f['side']), 'relation_mr' => $f['relation'], 'names_mr' => $f['names'], 'note_mr' => $f['note'], 'sort_order' => $i,
        ]));

        $venue = new Venue(['name' => 'Jay Shankar Festival Lawns', 'name_mr' => $s['venue'], 'address_mr' => $s['address'], 'latitude' => 20.0193, 'longitude' => 73.8167]);

        foreach ([
            'template' => $template, 'plan' => null, 'sections' => new Collection($sections->all()), 'events' => new Collection($events->all()),
            'venue' => $venue, 'familyMembers' => new Collection($family->all()), 'galleryImages' => $withMedia ? DemoMedia::gallery() : new Collection,
            'musicTrack' => $withMedia ? DemoMedia::music($demo['music'] ?? null) : null,
            'bridePhoto' => $withMedia ? DemoMedia::photo('bride', $key) : null,
            'groomPhoto' => $withMedia ? DemoMedia::photo('groom', $key) : null,
            'couplePhoto' => $withMedia ? DemoMedia::photo('couple', $key) : null,
            'heroBackground' => $withMedia ? DemoMedia::photo('hero', $key) : null,
        ] as $relation => $value) {
            $invitation->setRelation($relation, $value);
        }

        return $invitation;
    }
}
