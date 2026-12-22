# cPanel deployment

The cPanel deployment includes the production Composer `vendor/` directory, so the
server does not need Composer or a terminal to boot Laravel.

1. Clone this repository with cPanel Git Version Control.
2. Use `/home/ACCOUNT/repositories/gioiptv` as the repository path.
3. Keep the domain document root at `/home/ACCOUNT/gioiptv/public`.
4. Pull from `main`, then deploy `HEAD`.
5. Edit `/home/ACCOUNT/gioiptv/.env` in File Manager and set `APP_URL`, database
   credentials, `CRON_SECRET`, and `MAINTENANCE_TOKEN`.
6. Open `/maintenance`, unlock it with the generated token, run migrations, and
   clear caches.

The bootstrap script creates `.env` only when it does not exist and generates an
application key and maintenance token. It never overwrites an existing `.env`, so
future deployments preserve production settings.

Never commit `.env` or database passwords to Git.
