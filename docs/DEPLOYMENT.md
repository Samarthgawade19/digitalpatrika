# Deployment

Target: a Linux VPS (Ubuntu 22.04/24.04) with Nginx, PHP-FPM 8.2+ and MySQL 8, or any
equivalent managed hosting. The app also runs on shared hosting (no queue worker needed),
but a VPS is recommended.

## 1. Server packages

```bash
sudo apt install nginx mysql-server php8.2-fpm php8.2-mysql php8.2-mbstring php8.2-intl \
  php8.2-gd php8.2-zip php8.2-curl php8.2-xml php8.2-bcmath unzip git
# Node 20 for building assets (or build in CI and upload public/build)
```

PHP (`/etc/php/8.2/fpm/php.ini`):

```ini
upload_max_filesize = 40M
post_max_size = 40M
memory_limit = 512M          ; image decoding (photos up to 30 MP)
max_execution_time = 60
expose_php = Off
```

## 2. Database

```sql
CREATE DATABASE nimantran CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'nimantran'@'localhost' IDENTIFIED BY '…strong…';
GRANT ALL ON nimantran.* TO 'nimantran'@'localhost';
```

## 3. Application

```bash
cd /var/www && git clone <repo> nimantran && cd nimantran
composer install --no-dev --optimize-autoloader
cp .env.example .env && php artisan key:generate
```

Production `.env` (minimum):

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.in
SESSION_SECURE_COOKIE=true
LOG_LEVEL=warning

DB_DATABASE=nimantran
DB_USERNAME=nimantran
DB_PASSWORD=…

CACHE_STORE=redis            # or database
SESSION_DRIVER=redis         # or database
QUEUE_CONNECTION=redis       # or database

MAIL_MAILER=smtp             # real mail: password reset + expiry reminders
MAIL_HOST=… MAIL_USERNAME=… MAIL_PASSWORD=… MAIL_FROM_ADDRESS=no-reply@your-domain.in

ADMIN_EMAIL=you@your-domain.in
ADMIN_PASSWORD=…             # used once by the seeder; change it after first login

RAZORPAY_KEY_ID=rzp_live_…
RAZORPAY_KEY_SECRET=…
RAZORPAY_WEBHOOK_SECRET=…

# Behind Cloudflare / a load balancer:
TRUSTED_PROXIES=*
# Uploads on S3 / Cloudflare R2 (optional):
# MEDIA_DISK=s3  AWS_ACCESS_KEY_ID=… AWS_SECRET_ACCESS_KEY=… AWS_BUCKET=… AWS_URL=… AWS_ENDPOINT=…
```

Then:

```bash
php artisan migrate --force
php artisan db:seed --class=PlanSeeder --force
php artisan db:seed --class=TemplateSeeder --force
php artisan db:seed --class=AdminUserSeeder --force
php artisan storage:link
npm ci && npm run build
php artisan fonts:download          # fonts are committed; re-run only if fonts changed
php artisan optimize                # config, route, view, event caches
php artisan nimantran:check         # must report "No blocking problems"
sudo chown -R www-data:www-data storage bootstrap/cache
```

Do **not** run `DemoCustomerSeeder` / `DemoInvitationSeeder` in production (they skip themselves anyway).

## 4. Nginx

```nginx
server {
    listen 443 ssl http2;
    server_name your-domain.in;
    root /var/www/nimantran/public;
    index index.php;

    ssl_certificate     /etc/letsencrypt/live/your-domain.in/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/your-domain.in/privkey.pem;

    client_max_body_size 40M;
    charset utf-8;

    location / { try_files $uri $uri/ /index.php?$query_string; }

    # Fingerprinted assets, fonts and uploads: cache long
    location ~* ^/(build|fonts|images|storage)/ {
        expires 30d;
        add_header Cache-Control "public, max-age=2592000";
        try_files $uri =404;
    }

    # Never execute PHP from the uploads area
    location ^~ /storage/ { location ~ \.php$ { deny all; } }

    location ~ \.php$ {
        fastcgi_pass unix:/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
        fastcgi_hide_header X-Powered-By;
    }

    location ~ /\.(?!well-known) { deny all; }
}
server { listen 80; server_name your-domain.in; return 301 https://$host$request_uri; }
```

Enable gzip/brotli for `text/css application/javascript` (fonts are already compressed WOFF2).

## 5. Scheduler (required)

```cron
* * * * * cd /var/www/nimantran && php artisan schedule:run >> /dev/null 2>&1
```

Runs expiry reminders (09:00 IST) and analytics pruning (03:30 IST).

## 6. Queue worker (recommended)

Nothing *requires* a worker: expiry reminders are sent directly by the scheduled command and
page views are written after the response. Run a worker if you enable `ANALYTICS_QUEUE=true`
or add queued jobs later (Supervisor):

```ini
[program:nimantran-worker]
command=php /var/www/nimantran/artisan queue:work --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
user=www-data
numprocs=1
stopwaitsecs=3600
stdout_logfile=/var/www/nimantran/storage/logs/worker.log
```

Optional: `ANALYTICS_QUEUE=true` moves page-view writes to the queue (otherwise they run
after the response is sent, which needs no worker).

## Business mode

| `.env` flag | `false` (managed service, default) | `true` (self-service SaaS) |
|---|---|---|
| `SELF_SERVICE` | No sign-up or customer login (`/register` returns 404). Public pages show WhatsApp order buttons. | Customers sign up and build invitations themselves |
| `ONLINE_PAYMENTS` | Upgrade, checkout, orders and webhook routes return 404. Orders, payments and coupons are hidden in admin. | Razorpay checkout and webhooks |
| `PLAN_LIMITS` | Every invitation gets every feature (caps: 50 events, 200 photos). Plan prices are shown on the site only as package prices. | Plan limits apply, and expiry is set on publish |
| `EXPIRY_REMINDERS` | The reminder command does nothing | Daily reminder email before expiry |

The WhatsApp order number is the **WhatsApp number in Admin → Settings**. If it is empty, the
order buttons link to `/contact` instead. Run `php artisan config:cache` after changing the flags.
Admin → Settings shows the current mode.

## 7. Razorpay (self-service mode only)

1. Complete KYC; Razorpay requires the website to show Contact, Privacy, Terms and Refund pages
   (`/contact`, `/privacy`, `/terms`, `/refund-policy`). **Review the texts in `lang/mr/site.php` and `lang/en/site.php`.**
2. Put the live keys in `.env`.
3. Dashboard → Webhooks → add `https://your-domain.in/webhooks/razorpay`
   (shown in Admin → Settings) with events `payment.captured`, `order.paid`, `payment.failed`
   and the same secret as `RAZORPAY_WEBHOOK_SECRET`.
4. Make a ₹1 test purchase with a coupon and verify the order becomes "भरले" (paid).

## 8. Updating (zero-downtime-ish)

```bash
php artisan down --render="errors::503"
git pull
composer install --no-dev --optimize-autoloader
npm ci && npm run build
php artisan migrate --force
php artisan optimize:clear && php artisan optimize
php artisan queue:restart
php artisan up
```

## 9. Backups & monitoring

- Daily `mysqldump --single-transaction` + copy of `storage/app/public` (or rely on S3/R2 versioning).
- Health check endpoint: `GET /up` (returns 200).
- Logs: `storage/logs/laravel-YYYY-MM-DD.log` (daily, 30 days). Payment problems are logged as
  `payment.verification_failed` / `webhook.invalid_signature`; admin actions are in Admin → Activity log.

## Go-live checklist

- [ ] `php artisan nimantran:check` shows no FAIL and you understand each WARN
- [ ] HTTPS works, `APP_URL` is https, `APP_DEBUG=false`
- [ ] Admin password changed after first login
- [ ] Real SMTP works (test "forgot password")
- [ ] Cron and (if used) queue worker running
- [ ] Business mode flags set; in managed mode, WhatsApp number filled in Admin → Settings and an order button tested on a phone
- [ ] (Self-service mode only) Razorpay webhook configured and a live test payment succeeded
- [ ] Legal pages reviewed; contact details filled in Admin → Settings
- [ ] Backups scheduled
