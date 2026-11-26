# Digital Nimantran — मराठी डिजिटल निमंत्रण

A multi-user SaaS for creating Marathi-first digital wedding invitations,
served from dynamic URLs such as `https://example.com/nandini-weds-mahendra`.

> Status: **Phase 1 complete** (foundation, auth, roles, database schema, dashboards).
> The invitation builder, templates and public invitation pages arrive in Phases 2–5.
> Full documentation (`docs/`) is written in Phase 8.

## Stack

- Laravel 12 (PHP 8.2+). Laravel 13 needs PHP 8.3; upgrade path documented later.
- MySQL 8 / MariaDB 10.4+ (utf8mb4)
- Laravel Fortify (authentication), Blade, Tailwind CSS 4, Alpine.js, Vite
- Marathi (`mr`) is the default locale; English (`en`) is supported

## Local setup

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate

# create the database (utf8mb4), then set DB_* in .env
# set ADMIN_EMAIL / ADMIN_PASSWORD in .env for the initial admin account

php artisan migrate --seed
php artisan storage:link
npm run build            # or: npm run dev
php artisan serve        # http://127.0.0.1:8000
```

Seeded accounts:

| Role     | Email                        | Password                     |
|----------|------------------------------|------------------------------|
| Admin    | value of `ADMIN_EMAIL`       | value of `ADMIN_PASSWORD`    |
| Customer | `demo@digitalnimantran.test` | `password` (non-production only) |

## Tests

Tests run against a separate MySQL database `digitalpatrika_test` (see `phpunit.xml`):

```bash
php artisan test
```
