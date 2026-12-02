<?php

namespace App\Services;

use App\Enums\FamilySide;
use App\Enums\SectionType;
use App\Models\Invitation;
use App\Support\MarathiDate;
use App\Support\SafeUrl;
use App\Support\VideoEmbed;
use App\Templates\TemplateRegistry;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * Turns invitation data + its selected template into the public page.
 *
 *   Invitation data → TemplateRegistry (manifest, palette, section views) → HTML
 *
 * All data a template needs is prepared here; template views never query
 * the database (relations are eager-loaded once).
 */
class InvitationRenderer
{
    public function __construct(
        private TemplateRegistry $templates,
        private InvitationMediaService $mediaFeatures,
        private ShareService $share,
    ) {}

    /**
     * Invitation pages are always rendered in Marathi (the content language),
     * independent of the visitor's dashboard language preference.
     */
    public const CONTENT_LOCALE = 'mr';

    public function render(Invitation $invitation, bool $preview = false, ?string $orderUrl = null): string
    {
        $this->loadRelations($invitation);

        $previous = app()->getLocale();
        app()->setLocale(self::CONTENT_LOCALE);

        try {
            return view($this->templates->pageView($invitation->template), $this->viewData($invitation, $preview, $orderUrl))->render();
        } finally {
            app()->setLocale($previous);
        }
    }

    /** One eager-load call for everything a template may show (no N+1). */
    public function loadRelations(Invitation $invitation): void
    {
        $invitation->loadMissing([
            'template',
            'plan',
            'sections',
            'events.image',
            'venue',
            'familyMembers',
            'galleryImages.mediaFile',
            'musicTrack.mediaFile',
            'bridePhoto', 'groomPhoto', 'couplePhoto', 'heroBackground',
        ]);
    }

    /**
     * @param  string|null  $orderUrl  set only for public template demos: shows the "order this template" bar
     */
    public function viewData(Invitation $invitation, bool $preview = false, ?string $orderUrl = null): array
    {
        $key = $invitation->template->key;
        $features = $this->mediaFeatures->features($invitation);
        $heroMedia = $invitation->heroBackground;
        if ($heroMedia?->isVideo() && ! $features['background_video']) {
            $heroMedia = null;
        }
        $weddingAt = $invitation->wedding_at?->copy()->setTimezone($invitation->timezone);
        $venue = $invitation->venue;

        // Enabled sections in order, each resolved to the view that renders it.
        // Invitations without section rows (legacy/imported data) get the default order.
        $rows = $invitation->sections->isNotEmpty()
            ? $invitation->sections->where('enabled', true)->sortBy('sort_order')
                ->map(fn ($s) => ['type' => $s->section_type, 'heading' => $s->heading_mr, 'settings' => $s->settings ?? []])
            : collect(SectionType::cases())->reject(fn ($t) => $t === SectionType::Rsvp)
                ->map(fn ($t) => ['type' => $t, 'heading' => null, 'settings' => []]);

        $sections = $rows
            ->map(fn ($s) => $s + ['view' => $this->templates->sectionView($key, $s['type'])])
            ->filter(fn ($s) => $s['view'] !== null)
            ->values();

        return [
            'invitation' => $invitation,
            'template' => $invitation->template,
            'manifest' => $this->templates->manifest($key),
            'opener' => $this->opener($this->templates->manifest($key)),
            'cssVars' => $this->templates->cssVariables($invitation),
            'sections' => $sections,
            'hasSection' => fn (SectionType $type) => $sections->contains(fn ($s) => $s['type'] === $type),
            'preview' => $preview,
            'demo' => $orderUrl !== null || ! $invitation->exists, // sample data on a template demo
            'orderUrl' => $orderUrl,

            'bride' => $invitation->brideDisplayName(),
            'groom' => $invitation->groomDisplayName(),
            'brideTitle' => $invitation->bride_title_mr ?: __('invitation.default_bride_title'),
            'groomTitle' => $invitation->groom_title_mr ?: __('invitation.default_groom_title'),
            'headline' => $invitation->headline_mr ?: __('invitation.default_headline'),
            'tagline' => $invitation->tagline_mr ?: __('invitation.default_tagline'),
            'message' => $invitation->message_mr ?: __('invitation.default_message'),

            'weddingDate' => MarathiDate::date($weddingAt, devanagariDigits: true, withWeekday: true),
            'weddingTime' => $weddingAt && $weddingAt->format('H:i') !== '00:00' ? MarathiDate::time($weddingAt, true) : null,
            // Absolute ISO-8601 timestamp with offset (e.g. +05:30) for the client-side countdown.
            'weddingIso' => $weddingAt?->toIso8601String(),

            'events' => $invitation->events->map(fn ($e) => [
                'title' => $e->title_mr,
                'date' => $e->date_text_mr ?: MarathiDate::date($e->event_date, true),
                'time' => $e->start_time ? MarathiDate::time(Carbon::parse($e->start_time), true) : null,
                'venue' => $e->venue_name,
                'address' => $e->address,
                'mapUrl' => SafeUrl::http($e->map_url),
                'description' => $e->description_mr,
                'icon' => $this->iconKey($e->icon),
                'imageUrl' => $e->image?->url('md'),
            ]),

            'familyBride' => $invitation->familyMembers->where('side', FamilySide::Bride)->values(),
            'familyGroom' => $invitation->familyMembers->where('side', FamilySide::Groom)->values(),

            'venue' => $venue,
            'venueName' => $venue ? ($venue->name_mr ?: $venue->name) : null,
            'venueAddress' => $venue ? ($venue->address_mr ?: $venue->address) : null,
            'mapLink' => $venue ? SafeUrl::mapLink($venue->google_maps_url, $venue->latitude, $venue->longitude) : null,
            'mapEmbed' => $venue ? SafeUrl::mapEmbed($venue->latitude, $venue->longitude, $venue->address) : null,

            'gallery' => $invitation->galleryImages->filter(fn ($g) => $g->mediaFile)->values(),
            // Plan features are enforced at render time too (e.g. after a downgrade).
            'videoEmbed' => $features['video'] ? VideoEmbed::embedUrl($invitation->video_provider, $invitation->video_id) : null,
            'musicUrl' => $features['music'] ? $invitation->musicTrack?->mediaFile?->url() : null,

            'heroMedia' => $heroMedia,
            'whatsappUrl' => $this->share->whatsappUrl($invitation),
            'couplePhoto' => $invitation->couplePhoto?->url('md'),
            'bridePhoto' => $invitation->bridePhoto?->url('sm'),
            'groomPhoto' => $invitation->groomPhoto?->url('sm'),

            'meta' => $this->meta($invitation),
        ];
    }

    /**
     * Opening cover settings from the manifest: 'opener' => ['style' => 'doors|curtain|envelope',
     * 'panel' => <palette colour name>, 'trim' => ..., 'ink' => ...]. Colour names become
     * var(--name) so the cover follows the chosen palette; anything unexpected falls back.
     *
     * @return array{style: string, panel: string, trim: string, ink: string}
     */
    public function opener(array $manifest): array
    {
        $config = is_array($manifest['opener'] ?? null) ? $manifest['opener'] : [];
        $name = fn ($value, string $fallback) => is_string($value) && preg_match('/^[a-z0-9-]{1,30}$/', $value) ? $value : $fallback;

        return [
            'style' => in_array($config['style'] ?? null, ['doors', 'curtain', 'envelope'], true) ? $config['style'] : 'doors',
            'panel' => $name($config['panel'] ?? null, 'primary'),
            'trim' => $name($config['trim'] ?? null, 'accent'),
            'ink' => $name($config['ink'] ?? null, 'bg'),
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
            'image' => $this->ogImage($invitation),
            'indexable' => (bool) $invitation->is_indexable,
            'jsonLd' => $invitation->is_indexable ? $this->jsonLd($invitation, $title, $description) : null,
        ];
    }

    /**
     * Link-preview image for WhatsApp/Facebook (absolute URL, ≥ 600px wide).
     * Real photos are preferred; the template preview is the fallback.
     */
    private function ogImage(Invitation $invitation): ?array
    {
        $gallery = $invitation->relationLoaded('galleryImages') ? $invitation->galleryImages->first()?->mediaFile : null;

        foreach ([$invitation->heroBackground, $invitation->couplePhoto, $gallery] as $media) {
            if ($media?->isImage()) {
                return ['url' => $media->url(isset($media->conversions['md']) ? 'md' : null), 'width' => min(960, (int) $media->width) ?: null, 'height' => null, 'alt' => $invitation->coupleTitle()];
            }
        }

        $preview = $invitation->template?->preview_image_path;

        return $preview ? ['url' => asset($preview), 'width' => 390, 'height' => 693, 'alt' => $invitation->coupleTitle()] : null;
    }

    /** schema.org Event (only emitted when the couple opted in to search visibility). */
    private function jsonLd(Invitation $invitation, string $title, string $description): string
    {
        $data = array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'Event',
            'name' => $title,
            'description' => $description,
            'startDate' => $invitation->wedding_at?->copy()->setTimezone($invitation->timezone)->toIso8601String(),
            'eventStatus' => 'https://schema.org/EventScheduled',
            'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode',
            'url' => $invitation->publicUrl(),
            'location' => $invitation->venue ? array_filter([
                '@type' => 'Place',
                'name' => $invitation->venue->name_mr ?: $invitation->venue->name,
                'address' => $invitation->venue->address_mr ?: $invitation->venue->address,
            ]) : null,
        ]);

        // JSON_HEX_TAG prevents "</script>" breakouts from user content.
        return json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP);
    }

    /** Event icons come from a fixed set; anything else falls back to the default icon. */
    private function iconKey(?string $icon): string
    {
        return in_array($icon, config('nimantran.event_icons', []), true) ? $icon : 'default';
    }
}
