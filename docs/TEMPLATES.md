# Invitation templates

## How rendering works

```
InvitationRenderer::render($invitation)
  ├─ eager-load everything once (no queries inside views)
  ├─ TemplateRegistry::pageView($template)        → templates.{key}.page (or templates._base.page)
  ├─ for each enabled section (in the invitation's order):
  │     TemplateRegistry::sectionView($key, $type) → templates.{key}.sections.{type}
  │                                                 → templates._shared.sections.{type}
  │                                                 → (skipped if neither exists)
  └─ TemplateRegistry::cssVariables()             → palette colours as CSS custom properties
```

Templates are folders, not separate applications. They consume the same prepared data.

```
resources/views/templates/
  _shared/                 layout.blade.php (head, SEO, music button, lightbox), parts/, sections/
  _base/                   fallback page (used if a template folder is missing)
  paramparik/              manifest.php, page.blade.php, sections/*.blade.php
  adhunik/                 …
  rajeshahi/               …
resources/css/templates/   _shared.css, _base.css, {key}.css   (plain CSS, no framework)
resources/js/invitation.js countdown, music, reveal, lightbox, video care, share beacon (shared)
public/images/templates/   {key}.webp preview screenshots
```

## Data available in templates

Prepared by `InvitationRenderer::viewData()`:

| Variable | Meaning |
|---|---|
| `$invitation`, `$template`, `$manifest`, `$cssVars` | models / manifest / palette |
| `$sections` | ordered enabled sections: `type`, `heading`, `settings`, `view` |
| `$hasSection(SectionType::X)` | whether a section is shown |
| `$bride`, `$groom`, `$brideTitle`, `$groomTitle` | display names (Marathi preferred) and honorifics |
| `$headline`, `$tagline`, `$message` | wording with Marathi defaults from `lang/mr/invitation.php` |
| `$weddingDate`, `$weddingTime`, `$weddingIso` | Marathi date (Devanagari digits), time-of-day, ISO with `+05:30` for the countdown |
| `$events` | arrays: title, date, time, venue, address, mapUrl (safe), description, icon key |
| `$familyBride`, `$familyGroom` | relatives per side |
| `$venue`, `$venueName`, `$venueAddress`, `$mapLink`, `$mapEmbed` | venue + safe map URLs |
| `$gallery`, `$videoEmbed`, `$musicUrl` | gallery images, safe embed URL, music (plan-gated) |
| `$heroMedia`, `$couplePhoto`, `$bridePhoto`, `$groomPhoto` | media (image or video hero) |
| `$whatsappUrl`, `$meta`, `$preview` | guest share link, SEO meta, preview flag |

Always output user content with `{{ }}` (escaped). Use `parts/icon`, `parts/countdown`,
`parts/hero-media`, `parts/gallery-item`, `parts/heading` instead of re-implementing them.

## Creating a new template

1. Create `resources/views/templates/{key}/` (`key`: lowercase letters, digits, `_`).
2. Add `manifest.php`:

   ```php
   return [
       'fonts' => 'family=Gotu&family=Mukta:wght@400;600',   // Google Fonts css2 query
       'css' => 'resources/css/templates/{key}.css',
       'palettes' => [
           'default' => ['label' => 'Default', 'label_mr' => 'मूळ', 'colors' => [
               'primary' => '#8c2530', 'accent' => '#d4a12f', 'bg' => '#fbf7f0', 'text' => '#3b2a22',
           ]],
       ],
   ];
   ```

   Colours must be `#rrggbb`; they become `--primary`, `--accent`, … CSS variables.
3. Add `page.blade.php`:

   ```blade
   @extends('templates._shared.layout')
   @section('body_class', 'tpl-{key}')
   @section('content')
       @foreach ($sections as $section) @include($section['view']) @endforeach
   @endsection
   ```

4. Override only the sections that need a distinct look in `sections/{type}.blade.php`
   (`hero`, `couple`, `events`, `gallery`, `footer` are the usual ones). Everything else falls back to `_shared`.
5. Create `resources/css/templates/{key}.css` starting with `@import './_shared.css';`,
   and add it to `input` in `vite.config.js`. Run `npm run build`.
6. Self-host the fonts: `php artisan fonts:download`.
7. Admin → Templates → "Register new template", then edit name, palette, default sections and activate it.
8. Optional: save a 390×693 screenshot as `public/images/templates/{key}.webp`.

The test suite automatically checks every registered template renders, uses no
conjunct-breaking font and no `letter-spacing`.

## Fonts

Many fonts that claim Devanagari support break Marathi conjuncts. Verified in Chromium with
`महेंद्र क्षण ज्ञ श्र त्र ळ कार्यक्रम द्ध ट्ट स्त्र ह्म`:

- **Safe**: Baloo 2, Laila, Rozha One, Kalam, Gotu, Tiro Devanagari Marathi, Mukta, Hind, Khand, Noto Serif/Sans Devanagari.
- **Broken — do not use**: Yatra One, Amita, Kurale, Martel, Eczar, Sahitya (rejected by a test; Sahitya breaks the reph in मुहूर्त under lang="mr").

Never apply `letter-spacing` to Devanagari text (it pulls conjuncts apart).

## Rules for template authors

- Mobile first; test at 390 px width with no horizontal scroll.
- Keep animations subtle; respect `prefers-reduced-motion` (the shared CSS does).
- No inline `<script>` and no `on*=` attributes (the Content-Security-Policy blocks them).
- Background video must be `muted loop playsinline` (use `parts/hero-media`); music must never rely on autoplay.

## Template demos: photos and music

The public demo (`/templates/{key}/demo`) uses sample text plus optional media from `public/demo`:

- **Photos.** Put the photos in one folder and run `php artisan demo:photos C:\path\to\folder`.
  - File names: `bride`, `groom`, `couple`, `hero`, `gallery-1` … `gallery-12`. A template-specific photo can be added as e.g. `hero-chandani.jpg`.
  - The command creates WebP sizes in `public/demo/photos`.
  - Use only photos you are allowed to publish.
  - Without photos, every template shows its own monogram or illustration.
- **Music.** `public/demo/music/*.mp3` are original instrumentals generated by `tools/music/compose.py`, so they carry no copyright claims. A manifest picks one with `'demo' => ['music' => 'basuri-yaman']`.
  - `php artisan db:seed --class=MusicLibrarySeeder` adds them to the admin music library.
- In debug mode, `?nophotos=1` shows the demo without any photos, and the demo is not cached.
- Monogram initials must use `\App\Support\Initial::of($name)`, never `mb_substr`, so conjunct initials such as क्ष and श्री stay whole.
- Rozha One draws Devanagari digits like Latin ones (२९ looks like 29), so never use it for dates or numbers.
