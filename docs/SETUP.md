# Local development setup

## Requirements

- PHP 8.2+ with extensions: `pdo_mysql`, `mbstring`, `intl`, `fileinfo`, `gd` (**with WebP**), `zip`, `openssl`
- Composer 2, Node.js 20+ and npm
- MySQL 8 or MariaDB 10.4+ (XAMPP works)

> Laravel 13 requires PHP 8.3. The app targets Laravel 12 so it runs on PHP 8.2;
> upgrading PHP later allows a straightforward Laravel 13 upgrade.

## Install

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Create two databases with `utf8mb4` (Marathi text needs it):

```sql
CREATE DATABASE digitalpatrika      CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE DATABASE digitalpatrika_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Edit `.env`: `DB_*`, `APP_URL=http://127.0.0.1:8000`, and the initial admin:

```dotenv
ADMIN_EMAIL=admin@example.test
ADMIN_PASSWORD=choose-a-strong-one
```

Then:

```bash
php artisan migrate --seed     # plans, templates, admin, demo customer + demo invitation
php artisan storage:link       # serves uploads from storage/app/public
npm run build                  # or `npm run dev` for hot reload
php artisan serve
```

## Seeders

| Seeder | What it creates |
|---|---|
| `PlanSeeder` | Free ₹0 / Basic ₹499 / Premium ₹999 / Luxury ₹1499 (prices in paise) |
| `TemplateSeeder` | `paramparik`, `adhunik`, `rajeshahi` + default section order and preview images |
| `AdminUserSeeder` | Admin from `ADMIN_*` env (random password printed if empty; required in production) |
| `DemoCustomerSeeder` | `demo@digitalnimantran.test` / `password` — **skipped in production** |
| `DemoInvitationSeeder` | Published `nandini-weds-mahendra` with events, venue, family — **skipped in production** |

All seeders are idempotent (`updateOrCreate` / existence checks).

## Useful commands

| Command | Purpose |
|---|---|
| `php artisan test` | Run the test suite (MySQL `digitalpatrika_test`, see `phpunit.xml`) |
| `vendor/bin/pint` | Code style |
| `php artisan fonts:download` | Re-download self-hosted fonts after changing a template's fonts |
| `php artisan nimantran:check` | Production readiness checklist |
| `php artisan invitations:remind-expiring` | Send "expiring soon" emails (normally via scheduler) |
| `php artisan analytics:prune` | Remove raw analytics rows older than 400 days |
| `php artisan schedule:list` | Show scheduled tasks |

## Development notes

- Mail defaults to the `log` driver; emails appear in `storage/logs/laravel-*.log`.
- Without Razorpay keys, checkout shows an "online payment unavailable" message and
  orders stay pending; an admin can mark them paid (Admin → Orders). To test online
  payments use Razorpay **test mode** keys.
- Public invitation pages are cached. After editing Blade templates by hand during
  development run `php artisan cache:clear` (normal content edits invalidate automatically).
- Never use CSS `letter-spacing` on Devanagari text and only use fonts that pass the
  conjunct check (see [TEMPLATES.md](TEMPLATES.md#fonts)).
- On Windows the PHP built-in server is single-threaded; long uploads block other requests.
