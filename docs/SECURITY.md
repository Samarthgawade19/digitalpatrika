# Security

Summary of the threats considered and the protections implemented. Each item has
automated tests (see `tests/Feature`).

## Authentication & accounts

- Laravel Fortify; passwords hashed (bcrypt), password rules enforced.
- Login rate limit: 5 attempts/minute per email+IP; other auth pages 30/minute per IP.
- Deactivated users cannot log in and are logged out on their next request.
- Self-registration always creates a `customer`; `role`/`is_active` are not mass assignable.

## Authorisation (IDOR / broken access control)

- Every `{invitation}` route uses `InvitationPolicy` via `can:` middleware: owner or admin only.
  Non-owners receive **404** (not 403) so IDs cannot be probed.
- Child records use **scoped bindings**: an event/family member/gallery image must belong to the
  invitation in the URL. Reordering ignores ids that are not the invitation's own.
- Orders use `OrderPolicy`; only the owner can pay/verify.
- `/admin/*` is protected server-side by the `admin` middleware (not by hiding links).
- Suspended invitations can only be changed by admins.

## Input validation & output encoding

- Form Requests for every write; Marathi validation messages.
- Blade `{{ }}` escaping everywhere; JSON-LD uses `JSON_HEX_TAG` (no `</script>` breakout).
- User links (`map_url`, Google Maps URL) must be absolute `http(s)`; `javascript:`, `data:` etc. are rejected
  on input **and** filtered again on output (`SafeUrl`).
- Video: only a validated YouTube/Vimeo **id** is stored; embeds are rebuilt server-side
  (`youtube-nocookie.com`). Arbitrary HTML/iframes are never accepted.
- Theme colours: only palettes defined in template manifests; values re-validated as `#rrggbb`.
- Slugs: `[a-z0-9-]`, length limits, reserved words, unique including soft-deleted rows.

## File uploads

| Check | Images | Audio | Video |
|---|---|---|---|
| Extension allow-list | jpg/jpeg/png/webp | mp3 | mp4/webm |
| Sniffed MIME type | ✓ | ✓ | ✓ |
| Magic-byte signature | `getimagesize` | ID3 / MPEG frame sync | `ftyp` / EBML |
| Size limit | 8 MB | 12 MB | 30 MB |
| Other | 200–10 000 px, ≤ 30 MP (decompression-bomb guard) | | plan-gated |

- **SVG is never accepted** (can carry scripts). GIF is rejected.
- Images are **re-encoded to WebP**, which strips EXIF/GPS metadata and any embedded payload.
- Stored under random UUID names via the Storage abstraction; original names are display-only and sanitised.
- Nginx must not execute PHP under `/storage` (see DEPLOYMENT.md).
- Uploads are rate limited (30/minute per user).

## Payments

- Prices always come from the database; posted amounts are ignored.
- An order is paid only after: HMAC-SHA256 signature check (constant-time) **and** a server-side fetch of the
  payment from Razorpay confirming status, amount, currency and order id.
- Webhooks: HMAC of the raw body with the webhook secret; idempotent per event id; amount re-checked.
- Payment processing uses row locks; coupon redemption happens exactly once.
- Card/UPI/contact data is never stored (allow-listed payload fields only). Secrets stay in `.env`
  and are never rendered (the checkout page only receives the public key id).

## HTTP security

- `SecurityHeaders` middleware: `X-Content-Type-Options: nosniff`, `X-Frame-Options: DENY`,
  `Referrer-Policy: strict-origin-when-cross-origin`, restrictive `Permissions-Policy`,
  `Cross-Origin-Opener-Policy`, HSTS on HTTPS in production, `X-Powered-By` removed.
- **Content-Security-Policy**: `default-src 'self'`, no `unsafe-inline` scripts; the single inline
  script on invitation pages is allowed by SHA-256 hash (works with cached HTML). Public invitation
  pages also forbid `eval`. The dashboard allows `unsafe-eval` because Alpine.js evaluates `x-*`
  expressions (consider the Alpine CSP build to remove it). A test fails if any page contains an
  inline script not covered by the hash. `SECURITY_CSP_REPORT_ONLY=true` helps when trialling changes.
- CSRF on all state-changing routes except signed webhooks and the anonymous share-count beacon.
- Redirects after locale switch only go to same-host paths (no open redirect).

## Privacy

- Guests: no session, no cookies, no IP stored; analytics use a daily-salted HMAC hash.
- Bots and link-preview crawlers are not counted.
- Invitations are `noindex` unless the couple opts in; only opted-in invitations are in the sitemap.
- Fonts are self-hosted (no request to Google from guests).
- The activity log strips keys containing password/token/secret/signature/card/cvv/otp.

## Operational

- `APP_DEBUG=false` in production (checked by `php artisan nimantran:check`).
- Keep dependencies patched: `composer audit`, `npm audit`.
- Back up the database and uploads; restrict DB user privileges to the app database.

## Reporting

Report vulnerabilities privately to the support email configured in Admin → Settings.
