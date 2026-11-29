# Architecture

## Overview

```
Customer ──► Invitation ──► Template ──► InvitationRenderer ──► public page /{slug}
              │  sections, events, venue,      │ manifest, palette,
              │  family, gallery, media        │ section views
              └─ plan (limits/features) ◄── Order ◄── Payment (Razorpay / manual / free)
```

One Laravel application serves four audiences:

| Area | URL prefix | Auth | Notes |
|---|---|---|---|
| Public website | `/`, `/about`, `/templates`, `/pricing`, … | none | Blade + Tailwind + Alpine |
| Customer panel | `/dashboard`, `/invitations/*`, `/orders/*`, `/profile` | session | `InvitationPolicy` / `OrderPolicy` |
| Admin panel | `/admin/*` | session + `admin` middleware | every action logged |
| Public invitation | `/{slug}`, `/{slug}/share` | none, **sessionless** | cached HTML, plain CSS + tiny JS |
| Webhooks | `/webhooks/{provider}` | HMAC signature | CSRF-exempt |

The `/{slug}` route is registered last and only matches valid slugs; reserved words
(`config/nimantran.php → invitations.reserved_slugs`) can never become slugs.

## Code map

```
app/
  Enums/           InvitationStatus, SectionType, BuilderStep, OrderStatus (state machine), PaymentStatus, …
  Http/Controllers/
    Public/        Home, Page (marketing + template demos), InvitationPage (/{slug}), Seo (sitemap/robots)
    Customer/      Invitation, InvitationBuilder, Event, Venue, FamilyMember, Gallery, Photo,
                   Media, Share, Stats, Billing, Preview, Publish, SlugCheck
    Admin/         Dashboard, User, Invitation, Template, Plan, Coupon, Order, MusicLibrary, Setting, Report
  Http/Middleware/ SetLocale, EnsureUserIsActive, EnsureUserIsAdmin, SecurityHeaders
  Http/Requests/   one Form Request per write action
  Payments/        PaymentGateway interface, Razorpay\RazorpayGateway, DTOs
  Policies/        InvitationPolicy, OrderPolicy (non-owners get 404 → no ID probing)
  Services/        business logic (below)
  Templates/       TemplateRegistry
  Support/         Money, MarathiDate, MarathiTransliterator, SafeUrl, VideoEmbed, MapCoordinates,
                   OrderedList, Visitor, Fonts, SampleInvitation
```

Controllers stay thin: validation in Form Requests, authorisation in policies/middleware,
rules in services. A future `/api/v1` can reuse the same services.

## Services

| Service | Responsibility |
|---|---|
| `InvitationService` | create (slug + sections from template), update, change template/slug, design, publish/unpublish (+ expiry from plan), suspend, delete |
| `SlugService` | slug suggestion from English/Marathi names (transliteration), validation, uniqueness incl. soft-deleted |
| `InvitationContentService` | events, venue, family, gallery, photo slots; plan limits enforced server-side |
| `InvitationMediaService` | music (upload/library), YouTube/Vimeo video, hero video; plan features |
| `MediaService` | upload pipeline: signature + MIME checks, WebP re-encoding (lg/md/sm), storage abstraction |
| `InvitationRenderer` | prepares all view data, resolves template/section views, SEO meta; eager-loads everything once |
| `InvitationCache` | versioned page cache (`invitation-page:{id}:{v}:{global}`) |
| `BillingService` | quotes, coupons, orders, server-verified payment confirmation, webhooks, manual payments, plan application |
| `QrCodeService`, `ShareService` | QR (endroid) and Marathi WhatsApp message |
| `InvitationStatsService` | aggregate analytics |
| `ActivityLogger` | audit log (sensitive keys stripped) + application log |

## Request flow: public invitation

1. `InvitationPageController` runs **without** session/cookie/CSRF middleware.
2. One indexed query loads the invitation; draft/unknown → 404, expired → 410, unpublished/suspended → 404 (Marathi message).
3. `InvitationCache::rememberPage()` returns cached HTML or renders via `InvitationRenderer` (≈10 queries, all eager-loaded).
4. Response: `ETag` + `Cache-Control: public, no-cache` (cheap 304s, edits visible immediately), `X-Robots-Tag: noindex` unless the couple opted in.
5. A non-bot view is recorded **after** the response (`defer()`), or on the queue when `ANALYTICS_QUEUE=true`.

Cache invalidation: `InvitationCacheObserver` listens to Invitation and its children
(per-invitation) and to Template/TemplateSection/Plan/Setting/library music (global).
Bulk query-builder updates fire no events — such code calls `InvitationCache::forget()` itself
(see `OrderedList::apply`).

## Builder

`BuilderStep` enum defines the 10 steps. Each step is a Blade partial
(`resources/views/customer/invitations/steps/*`). Forms autosave via the Alpine
`autosaveForm` component (debounced JSON `PUT`, inline Marathi validation errors,
`beforeunload` warning) and still work as plain forms without JavaScript.

## Payments

```
customer → BillingService::checkout (price from plans table, coupon validated)
        → PaymentGateway::createOrder (Razorpay order)  → Razorpay Checkout in browser
        → POST /orders/{order}/verify  → verifyCheckout: HMAC(order|payment, secret)
                                         + GET /payments/{id} (status, amount, currency, order id)
        → applyVerifiedPayment (row locks, idempotent) → markPaid → coupon redemption → applyPlan
webhook → parseWebhook (HMAC of raw body) → WebhookEvent (unique provider+event_id) → same path
admin   → markPaidManually (offline UPI/cash, logged)
```

An order is **never** marked paid from client data. A zero-total order (100% coupon)
completes without a gateway. Only plan upgrades can be purchased.

## Localisation

`lang/mr` (default) and `lang/en`; `SetLocale` picks user preference → session → `APP_LOCALE`.
No Marathi text is hard-coded in PHP logic. Invitation pages always render in Marathi
(`InvitationRenderer::CONTENT_LOCALE`). Dates use `MarathiDate` (Devanagari digits,
सकाळी/दुपारी/सायंकाळी/रात्री from `lang/*/datetime.php`).

## Scheduled tasks (`routes/console.php`)

| Task | When |
|---|---|
| `invitations:remind-expiring` | daily 09:00 IST — email 7 days before expiry (once) |
| `analytics:prune` | daily 03:30 IST |
| `auth:clear-resets` | daily |
