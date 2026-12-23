# Standalone Docker deployment

GIO IPTV can run without cPanel, shared-hosting deployment hooks, or a provider-specific Git system.
Docker runs the Laravel application and MySQL database together.

## First run

1. Install Docker Desktop (Windows/macOS) or Docker Engine + Compose (Linux).
2. Copy `.env.docker.example` to `.env.docker`.
3. Replace `APP_KEY` and both database passwords with private values.
4. Start the application:

```bash
docker compose up -d --build
```

5. Open `http://localhost:8080`.

The application container automatically creates storage directories, runs pending migrations,
clears Laravel caches, and creates the storage link during startup.

## Useful commands

```bash
docker compose logs -f app
docker compose restart app
docker compose down
docker compose up -d --build
```

The database and storage are kept in Docker-managed volumes. `docker compose down` does not delete
them. Do not use `docker compose down -v` unless you intentionally want to erase the database.

## Production

Put a reverse proxy such as Caddy, Nginx, or Traefik in front of port `8080` for HTTPS and a domain.
Keep `.env.docker` outside Git and configure backups for the `gio_database` and `gio_storage` volumes.
