# Database

MySQL 8 / MariaDB 10.4+, charset `utf8mb4` (required for Marathi). All schema changes
are migrations in `database/migrations`. Money is stored as **integers in paise**.

## Entity overview

```
users 1─* invitations *─1 templates 1─* template_sections
             │  *─1 plans
             ├─1 venues
             ├─* invitation_sections
             ├─* events
             ├─* family_members
             ├─* gallery_images *─1 media_files
             ├─* invitation_views / invitation_shares
             ├─→ media_files (bride/groom/couple photo, hero background)
             └─→ music_tracks ─→ media_files
users 1─* orders *─1 plans,  orders *─1 coupons,  orders 1─* payments,  orders 1─1 coupon_redemptions
```

## Tables

| Table | Purpose | Key constraints |
|---|---|---|
| `users` | customers & admins (`role`), `locale`, `is_active`, soft deletes | unique `email` |
| `plans` | price (paise), validity, limits (`max_events`, `max_gallery_images`) and feature flags | unique `code`, soft deletes |
| `templates` | `key` = folder under `resources/views/templates`, default palette, active/premium | unique `key`, soft deletes |
| `template_sections` | default section enable/order per template | unique (`template_id`, `section_type`) |
| `invitations` | the invitation: couple names (Marathi + English), photos, wedding moment + timezone, wording, music/video, theme overrides, SEO, status, `published_at`, `expires_at`, `is_indexable`, counters | **unique `slug` (incl. soft-deleted)**, FK user (cascade), template (restrict), plan (null on delete); indexes (user, status), (status, expires_at) |
| `invitation_sections` | per-invitation section enabled/order/heading + JSON `settings` | unique (`invitation_id`, `section_type`) |
| `venues` | one main venue per invitation, lat/lng, maps URL | unique `invitation_id` |
| `events` | हळदी, विवाह… date/time, tithi text, venue override, icon key, order | index (invitation, sort_order) |
| `family_members` | relatives per side (bride/groom) | index (invitation, side, sort_order) |
| `media_files` | registry of every stored file: disk, generated path, MIME, size, dimensions, WebP `conversions` | unique `uuid`; binaries are never stored in the DB |
| `gallery_images` | invitation ↔ media file + caption + order | cascade |
| `music_tracks` | library (`user_id` null) or customer uploads | |
| `orders` | number, subtotal/discount/total (paise), status, `paid_at`, plan snapshot in `meta` | unique `number`; FK user & plan **restrict** (financial history) |
| `payments` | provider, provider order/payment ids, status, amount, sanitised `payload` | unique (`provider`, `provider_payment_id`) |
| `coupons` / `coupon_redemptions` | percent/fixed, limits, validity; one redemption per order | unique `code`; unique `order_id` |
| `webhook_events` | idempotency log for provider webhooks | unique (`provider`, `event_id`) |
| `invitation_views` / `invitation_shares` | raw analytics: daily-salted visitor hash (no IP), device, referrer host, channel | index (invitation, created_at) |
| `settings` | key/value admin settings (support contacts, announcement) — never secrets | unique `key` |
| `activity_logs` | audit trail: actor, action, polymorphic subject, sanitised properties, IP | indexes (action, time), (user, time) |
| `sessions`, `cache`, `jobs`, `failed_jobs`, `password_reset_tokens` | Laravel framework tables | |

## Design decisions

- **JSON only where flexible**: `invitation_sections.settings`, `templates.default_theme`,
  `invitations.theme_overrides`, `media_files.conversions`, `orders.meta`, `payments.payload`.
  Plan limits and features are typed columns so they can be queried and validated.
- **Status vs expiry**: expiry is computed from `expires_at`; data is never deleted on expiry.
- **Soft deletes** on users, invitations, plans, templates, coupons, media files: history is kept and
  deleted invitation slugs stay reserved (an old shared link can never be taken over).
- **Mass assignment**: ownership, status, slug, plan, money and payment fields are not fillable; they are
  set explicitly in services.
- **Timezone**: the app runs in `Asia/Kolkata`; invitations also store `timezone` so countdowns use an absolute ISO-8601 time.
