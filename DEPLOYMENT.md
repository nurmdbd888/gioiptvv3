# GIO IPTV deployment

GIO IPTV is deployable as a self-contained Docker application. cPanel Git is optional and is
not required for production operation.

## Recommended deployment: Docker

Copy the project to a server with Docker installed, then create the environment file:

```bash
cp .env.docker.example .env.docker
```

Change at least `APP_KEY`, `DB_PASSWORD`, `MYSQL_ROOT_PASSWORD`, `APP_URL`, and
`MAINTENANCE_TOKEN`. Start the application:

```bash
docker compose up -d --build
```

The web application listens on port `8080`. Put a reverse proxy or load balancer in front of
that port for HTTPS and your domain. The application container automatically runs pending
migrations and creates the storage link during startup.

### Updates

```bash
git pull origin main
docker compose up -d --build
```

The database and storage remain in named Docker volumes. Do not use `docker compose down -v`
unless you intentionally want to delete all application data.

### Backups

Back up both named Docker volumes regularly:

- `gio_database` — MySQL data
- `gio_storage` — uploaded files, generated files, and logs

Use your infrastructure provider's volume snapshots or a scheduled backup tool. Test a restore
before relying on the backup.

## Maintenance page

After the application is running, open `/maintenance` and enter the `MAINTENANCE_TOKEN` from
`.env.docker`. The page can check the runtime, database, PHP extensions, and writable folders.
It can also run pending migrations and clear Laravel caches.

## Non-Docker PHP hosting

The application can still run on ordinary PHP hosting, but the host must provide PHP 8.1+,
Composer dependencies, a MySQL database, writable `storage` and `bootstrap/cache` directories,
and a document root pointing to `public/`. Docker is preferred because it packages those runtime
requirements consistently and avoids provider-specific Git deployment behavior.
