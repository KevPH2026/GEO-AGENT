# GEO AGENT Deployment

GEO AGENT runs as a Laravel application with PostgreSQL, Redis, queue workers, scheduler, and optional Reverb realtime updates.

## Docker Production

```bash
cp .env.prod.example .env.prod
vi .env.prod
docker compose --env-file .env.prod -f docker-compose.prod.yml build
docker compose --env-file .env.prod -f docker-compose.prod.yml up -d
```

## Checklist

- Set a real `APP_URL`, strong database credentials, and a strong admin password.
- Keep `.env.prod`, uploads, logs, and database backups outside public version control.
- Confirm PostgreSQL, Redis, queue workers, scheduler, and writable storage paths.
- Open Analytics after the first run to confirm task, distribution, and access logs are flowing.
