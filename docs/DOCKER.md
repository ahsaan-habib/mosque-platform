# Docker Deployment Guide

This guide explains how to run Mosque Portal using Docker. Docker is the recommended approach for self-hosted deployments because it handles all dependencies and avoids server configuration.

## Prerequisites

- [Docker Engine](https://docs.docker.com/engine/install/) 24+
- [Docker Compose](https://docs.docker.com/compose/install/) v2 (included with Docker Desktop)
- A domain name pointed at your server (for HTTPS in production)

---

## Development (Local)

### 1. Clone and configure

```bash
git clone https://github.com/your-org/mosque-portal.git
cd mosque-portal
cp .env.example .env
```

Edit `.env` and set at minimum:

```env
MOSQUE_NAME="Al-Noor Islamic Centre"
MOSQUE_LOCATION="London, UK"
MOSQUE_LATITUDE=51.5074
MOSQUE_LONGITUDE=-0.1278
APP_TIMEZONE=Europe/London
MOSQUE_LOCALES=en,ar
```

### 2. Start all services

```bash
docker compose up -d
```

This starts:
| Service | URL |
|---------|-----|
| Mosque Portal | http://localhost:8080 |
| phpMyAdmin *(with `--profile tools`)* | http://localhost:8081 |

### 3. First run

On first start, the entrypoint automatically:
1. Generates an app key
2. Waits for MySQL to be ready
3. Runs all database migrations
4. Seeds initial demo data (if no admin user exists)
5. Creates the storage symlink

### 4. Admin login

Navigate to `http://localhost:8080/admin` and log in with:
- **Email:** value of `MOSQUE_ADMIN_EMAIL` (default: `admin@mosque.local`)
- **Password:** value of `MOSQUE_ADMIN_PASSWORD` (default: `password`)

**Change the password immediately** through Admin → Users.

---

## Production Deployment

### Option A — Single server (VPS / Cloud VM)

#### 1. Prepare the server

```bash
# Install Docker
curl -fsSL https://get.docker.com | sh
sudo usermod -aG docker $USER   # log out and back in

# Install Certbot (for HTTPS)
sudo apt install certbot
```

#### 2. Clone and configure

```bash
git clone https://github.com/your-org/mosque-portal.git /opt/mosque
cd /opt/mosque
cp .env.example .env
```

Edit `.env` with production values:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourmosque.org
APP_KEY=                        # will be generated on first run

MOSQUE_NAME="Your Mosque Name"
MOSQUE_LOCATION="City, Country"
MOSQUE_LATITUDE=XX.XXXX
MOSQUE_LONGITUDE=XX.XXXX
APP_TIMEZONE=Your/Timezone

MOSQUE_ADMIN_EMAIL=admin@yourmosque.org
MOSQUE_ADMIN_PASSWORD=ChangeThis!StrongPassword

DB_DATABASE=mosque
DB_USERNAME=mosque_user
DB_PASSWORD=StrongDbPassword123!
DB_ROOT_PASSWORD=StrongRootPassword456!
```

#### 3. Start production stack

```bash
docker compose -f docker-compose.yml -f docker-compose.prod.yml up -d
```

#### 4. Set up reverse proxy with HTTPS (Nginx on host)

```nginx
server {
    listen 443 ssl;
    server_name yourmosque.org;

    ssl_certificate     /etc/letsencrypt/live/yourmosque.org/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/yourmosque.org/privkey.pem;

    location / {
        proxy_pass       http://127.0.0.1:8080;
        proxy_set_header Host              $host;
        proxy_set_header X-Real-IP         $remote_addr;
        proxy_set_header X-Forwarded-For   $proxy_add_x_forwarded_for;
        proxy_set_header X-Forwarded-Proto $scheme;
    }
}
server {
    listen 80;
    server_name yourmosque.org;
    return 301 https://$host$request_uri;
}
```

```bash
sudo certbot --nginx -d yourmosque.org
sudo systemctl reload nginx
```

### Option B — Docker Swarm / Kubernetes

For multi-node clusters, adapt `docker-compose.prod.yml` for your orchestrator. The app image is stateless; only `mosque_storage` needs a persistent volume.

---

## Useful Docker Commands

```bash
# View logs
docker compose logs -f app

# Run artisan commands inside the container
docker compose exec app php artisan migrate
docker compose exec app php artisan db:seed
docker compose exec app php artisan config:cache

# Open a shell in the container
docker compose exec app sh

# Restart the app after code changes (dev)
docker compose restart app

# Rebuild the image after Dockerfile changes
docker compose build app && docker compose up -d app

# Stop everything
docker compose down

# Remove all data (dangerous — wipes the database!)
docker compose down -v
```

---

## Persisted Data

| Volume | Contents |
|--------|----------|
| `mosque_storage` | Uploaded logos, images, Excel prayer-time files |
| `mosque_db` | MySQL database |
| `mosque_redis` | Redis cache and session data |

Back up `mosque_storage` and `mosque_db` regularly:

```bash
# Database backup
docker compose exec db \
  mysqldump -u root -p"${DB_ROOT_PASSWORD}" mosque > backup_$(date +%Y%m%d).sql

# Storage backup
docker run --rm \
  -v mosque_storage:/data \
  -v $(pwd)/backups:/backup \
  alpine tar czf /backup/storage_$(date +%Y%m%d).tar.gz /data
```

---

## Updating

```bash
cd /opt/mosque
git pull origin main
docker compose -f docker-compose.yml -f docker-compose.prod.yml build app
docker compose -f docker-compose.yml -f docker-compose.prod.yml up -d
```

Migrations run automatically on startup via the entrypoint script.

---

## Troubleshooting

| Symptom | Fix |
|---------|-----|
| `APP_KEY` error on first visit | The entrypoint should generate it automatically. If not: `docker compose exec app php artisan key:generate` |
| 502 Bad Gateway | PHP-FPM may still be starting. Wait 30 s and retry. Check `docker compose logs app`. |
| Database connection refused | The db container may still be initialising. Check `docker compose logs db`. |
| Uploaded files not persisting | Ensure `mosque_storage` volume is mounted and not being rebuilt on each deploy. |
| Permission denied on storage | `docker compose exec app chown -R www-data:www-data storage` |
