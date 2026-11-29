# Digital Nimantran — डिजिटल निमंत्रण

A multi-user SaaS for **Marathi-first digital wedding invitations**. Couples build an
invitation in a 10-step builder and share one link, e.g. `https://example.com/nandini-weds-mahendra`,
on WhatsApp. The public page is a fast, mobile-first page rendered from one of several
Marathi templates.

## Business mode

The app runs in one of two modes, chosen in `.env` (see [docs/DEPLOYMENT.md](docs/DEPLOYMENT.md#business-mode)):

- **Managed service (default)**: the website only shows templates, demos and package prices.
  Customers tap **"WhatsApp वर ऑर्डर करा"** and send the chosen template on WhatsApp. The admin
  creates the invitation (Admin → Invitations → New invitation), saves the client's name and
  mobile number, builds it in the builder, and sends the link back with one click. In this
  mode there is no customer login, no online payment, no plan limits and no automatic expiry.
- **Self-service SaaS**: customers sign up, build, pay online (Razorpay) and publish themselves.
  Turn it on with `SELF_SERVICE`, `ONLINE_PAYMENTS`, `PLAN_LIMITS` and `EXPIRY_REMINDERS` set to `true`.

## Features

- **Customer builder** (autosave): template → couple & photos → wedding details →
  events → venue & Google Maps → family → gallery → music & video → colours & sections → publish.
- **3 Marathi templates** (पारंपरिक, आधुनिक, राजेशाही) with colour palettes, section
  toggles/order, video or photo cover, countdown, gallery lightbox, background music.
- **Sharing**: WhatsApp message in Marathi, QR code (PNG/SVG/printable card), copy link.
- **Plans & payments**: Free/Basic/Premium/Luxury (editable), coupons, Razorpay checkout
  verified server-side, webhooks, offline payments recorded by admins.
- **Admin panel**: customers, invitations (suspend), templates, plans, coupons, orders,
  payments, music library, settings, reports, activity log.
- **Platform**: page caching, privacy-friendly analytics, opt-in SEO (sitemap, OG, JSON-LD),
  CSP & security headers, expiry reminders, self-hosted fonts, Marathi/English UI.

## Tech stack

| | |
|---|---|
| Backend | Laravel 12.74 (PHP ≥ 8.2), Fortify auth, MySQL 8 / MariaDB 10.4+ |
| Frontend | Blade, Tailwind CSS 4, Alpine.js (dashboard only), Vite 6 |
| Invitations | Plain CSS per template + ~4 KB vanilla JS, self-hosted Devanagari fonts |
| Packages | `intervention/image` 3 (WebP), `endroid/qr-code` 6 |

## Quick start (local)

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
# create a utf8mb4 database, set DB_* and ADMIN_EMAIL / ADMIN_PASSWORD in .env
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve          # http://127.0.0.1:8000
```

Seeded accounts: the admin from `ADMIN_EMAIL`/`ADMIN_PASSWORD`; demo customer
`demo@digitalnimantran.test` / `password` (non-production only). Demo invitation:
`/nandini-weds-mahendra`.

## Tests

```bash
php artisan test          # 271 tests, uses the MySQL database `digitalpatrika_test`
```

`tests/Feature/MvpAcceptanceTest.php` walks all 25 MVP acceptance criteria end to end.

## Documentation

| Document | Contents |
|---|---|
| [docs/SETUP.md](docs/SETUP.md) | Local development setup, seeders, useful commands |
| [docs/ARCHITECTURE.md](docs/ARCHITECTURE.md) | Modules, request flow, services, caching, payments |
| [docs/DATABASE.md](docs/DATABASE.md) | Tables, relationships, constraints |
| [docs/TEMPLATES.md](docs/TEMPLATES.md) | How the template engine works and how to build a new template |
| [docs/DEPLOYMENT.md](docs/DEPLOYMENT.md) | Production server, cron, queue, Nginx, Razorpay, go-live checklist |
| [docs/SECURITY.md](docs/SECURITY.md) | Threat model and the protections in place |

Before going live, run `php artisan nimantran:check` and review the legal page texts in
`lang/mr/site.php` (privacy, terms, refund).
