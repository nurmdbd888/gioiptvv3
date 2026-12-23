# cPanel Git deployment

This repository is ready for **cPanel → Git Version Control** deploys. Composer is not required on the server: production `vendor/` is shipped as `deploy/vendor.zip` and unpacked by `.cpanel.yml`.

Requires **PHP 8.2+** (MultiPHP Manager) with mbstring, openssl, pdo_mysql, tokenizer, xml, ctype, fileinfo, curl.

## One-time setup

1. In cPanel → **MySQL Databases**, create a database + user (All Privileges). Note the full prefixed names.
2. In cPanel → **Git Version Control** → Create:
   - Clone URL: `https://github.com/nurmdbd888/gioiptvv3.git`
   - Repository Path: `/home/ACCOUNT/repositories/gioiptv`
   - Repository Name: `gioiptv`
3. Pull branch `main`, then click **Deploy HEAD Commit**.
4. Set the domain **document root** to `/home/ACCOUNT/gioiptv/public` (cPanel → Domains).
5. Edit `/home/ACCOUNT/gioiptv/.env` in File Manager:
   - `APP_URL=https://yourdomain.com`
   - `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`
   - `CRON_SECRET` (long random string)
   - Leave `APP_KEY` / `MAINTENANCE_TOKEN` if the bootstrap already filled them
6. Open `https://yourdomain.com/maintenance`, unlock with `MAINTENANCE_TOKEN`, run migrations, clear caches.
7. Cron (every minute), adjust PHP path if needed:

```bash
* * * * * cd /home/ACCOUNT/gioiptv && /usr/local/bin/php artisan schedule:run >> /dev/null 2>&1
```

No SSH cron? Use a daily URL cron: `https://yourdomain.com/cron/daily?secret=YOUR_CRON_SECRET`

## What deploy does

`.cpanel.yml` copies the app into `/home/gioiptvc/gioiptv/`, unzips `deploy/vendor.zip`, and runs `deploy/cpanel-bootstrap.php`.

The bootstrap script:

- Creates `.env` from `.env.example` **only if `.env` is missing**
- Generates `APP_KEY` and `MAINTENANCE_TOKEN` when empty / placeholder
- Forces `APP_ENV=production` and `APP_DEBUG=false`
- Ensures writable `storage/` and `bootstrap/cache/` directories

It **never overwrites** an existing `.env`. Existing `storage/` is preserved on later deploys.

If your cPanel account is not `gioiptvc`, edit `DEPLOYPATH` in `.cpanel.yml` before pushing.

## Updates

```text
cPanel → Git Version Control → Pull → Deploy HEAD Commit
```

## Alternative: public_html bridge

If you cannot change the document root, copy `public/*` into `public_html/` and use `deploy/public_html_index.php` as `public_html/index.php` (points at `../gioiptv`).

## Security

Never commit `.env` or real database passwords. Rotate admin password after first login.
