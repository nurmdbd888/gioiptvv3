# GIO IPTV (Laravel 10)

Subscription management and sales site for IPTV: public site with an interactive pricing selector, customer dashboard,
admin panel (orders, customers, plans, blog, tickets, SEO, settings, CSV import), ZeptoMail emails and renewal reminders.
Runs on plain cPanel shared hosting. No Node.js needed (CSS/JS are already built and bundled).

Requires PHP 8.2+ (8.2/8.3/8.4 recommended) with the usual extensions (mbstring, openssl, pdo_mysql, tokenizer, xml, ctype, fileinfo, curl).

## cPanel Git deploy

See [CPANEL-DEPLOYMENT.md](CPANEL-DEPLOYMENT.md). Clone `https://github.com/nurmdbd888/gioiptvv3.git` in cPanel Git Version Control, deploy `HEAD`, point the domain document root at `gioiptv/public`, then configure `.env`.

## Run locally on Windows (WAMP)

1. Install Composer from https://getcomposer.org (when asked for PHP, pick WAMP's php.exe, e.g. E:\SOFTWARE\WAMP\bin\php\php8.3.28\php.exe).
2. Extract this folder, e.g. to E:\Projects\gio-iptv-laravel
3. In phpMyAdmin create a NEW empty database: gio_iptv_laravel (utf8mb4_unicode_ci).
4. Open CMD in the project folder and run:

       copy .env.example .env
       composer install
       php artisan key:generate

   Open .env and set:  DB_DATABASE=gio_iptv_laravel   DB_USERNAME=root   DB_PASSWORD=   (blank on WAMP)

       php artisan migrate --seed
       php artisan serve

5. Open http://127.0.0.1:8000  -  admin login: admin@gioiptv.com / Admin@2025!  (change it immediately)

## Deploy to cPanel

1. Locally run `composer install --no-dev --optimize-autoloader` (so the vendor folder is production-ready).
2. In cPanel > MySQL Databases create a database + user (All Privileges). Note the full prefixed names.
3. Create the production .env (copy .env.example, then edit):

       APP_ENV=production
       APP_DEBUG=false
       APP_URL=https://yourdomain.com
       DB_DATABASE=cpuser_gio   DB_USERNAME=cpuser_gio   DB_PASSWORD=...   (host stays 127.0.0.1 or localhost)
       CRON_SECRET=a-long-random-string
       APP_KEY=   <- run `php artisan key:generate --show` locally and paste the result

4. Zip the project (include vendor and .env, exclude nothing else) and upload to /home/USER/ via File Manager, extract to /home/USER/gio-iptv/
5. Put the website files in public_html:
   - copy everything inside gio-iptv/public/ (css, js, .htaccess, robots.txt, favicon...) into public_html/
   - copy deploy/public_html_index.php over public_html/index.php  (it points to ../gio-iptv)
   Alternative: for an addon domain or subdomain you can set its Document Root to /home/USER/gio-iptv/public in cPanel > Domains and skip this step.
6. Database tables: cPanel has no terminal on some plans. Easiest: run `php artisan migrate --seed` locally against a
   local DB, export it from phpMyAdmin and Import into the cPanel database. If you have Terminal/SSH, run
   `php artisan migrate --seed --force` in /home/USER/gio-iptv instead.
7. Make sure storage/ and bootstrap/cache/ are writable (permissions 755, or 775 if you get permission errors).
8. cPanel > MultiPHP Manager: select PHP 8.1 or newer for the domain.
9. Cron job (cPanel > Cron Jobs, every minute):

       * * * * * cd /home/USER/gio-iptv && /usr/local/bin/php artisan schedule:run >> /dev/null 2>&1

   (on some hosts the PHP path is /usr/bin/php or /opt/cpanel/ea-php82/root/usr/bin/php).
   No terminal cron? Use a URL cron once a day:  https://yourdomain.com/cron/daily?secret=YOUR_CRON_SECRET
   It marks finished subscriptions as expired and sends the 7 / 3 / 1 day renewal reminders.

## First steps in the admin panel

- Settings > Email: ZeptoMail Send Mail token, verified from-address, then "Send test".
- Settings > Integrations: Tawk.to IDs, Google Analytics.
- Plans: edit prices (the website pricing selector is built from these) and Settings > Pricing for extra-device prices.
- Logo: drop a logo.png into public/ (or public_html/) and it replaces the text logo.
- Orders > New order: pick a customer, plan, fill credentials, tick "email the credentials".

## Rebuilding the CSS (only if you change views)

    npm install
    npm run build
