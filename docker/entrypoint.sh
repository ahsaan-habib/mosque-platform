#!/usr/bin/env bash
# ─────────────────────────────────────────────────────────────────────────────
# Mosque Portal — Docker Entrypoint
# ─────────────────────────────────────────────────────────────────────────────
set -e

APP_DIR="/var/www/html"
cd "$APP_DIR"

echo "──────────────────────────────────────────────"
echo "  Mosque Portal — Starting up"
echo "──────────────────────────────────────────────"

# ── 1. Ensure .env exists ─────────────────────────────────────────────────────
if [ ! -f ".env" ]; then
    echo "[entrypoint] No .env found — copying from .env.example"
    cp .env.example .env
fi

# ── 2. Generate app key if missing ───────────────────────────────────────────
if grep -q "^APP_KEY=$" .env || grep -q "^APP_KEY=\"\"$" .env; then
    echo "[entrypoint] Generating application key..."
    php artisan key:generate --force
fi

# ── 3. Wait for the database ──────────────────────────────────────────────────
DB_CONNECTION="${DB_CONNECTION:-sqlite}"

if [ "$DB_CONNECTION" = "mysql" ] || [ "$DB_CONNECTION" = "mariadb" ]; then
    DB_HOST="${DB_HOST:-db}"
    DB_PORT="${DB_PORT:-3306}"

    echo "[entrypoint] Waiting for MySQL at ${DB_HOST}:${DB_PORT}..."
    until mysqladmin ping -h"$DB_HOST" -P"$DB_PORT" --silent 2>/dev/null; do
        sleep 2
    done
    echo "[entrypoint] Database is ready."
fi

# ── 4. Run migrations ─────────────────────────────────────────────────────────
echo "[entrypoint] Running database migrations..."
php artisan migrate --force

# ── 5. Seed on first run (only if the users table is empty) ──────────────────
USER_COUNT=$(php artisan tinker --execute="echo App\Models\User::count();" 2>/dev/null | tail -1 || echo "0")
if [ "$USER_COUNT" = "0" ]; then
    echo "[entrypoint] No users found — seeding initial data..."
    php artisan db:seed --force
fi

# ── 6. Storage link ───────────────────────────────────────────────────────────
if [ ! -L "$APP_DIR/public/storage" ]; then
    echo "[entrypoint] Creating storage symlink..."
    php artisan storage:link
fi

# ── 7. Cache config / routes / views in production ───────────────────────────
if [ "${APP_ENV:-production}" = "production" ]; then
    echo "[entrypoint] Caching configuration, routes, and views..."
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
fi

echo "[entrypoint] Starting Nginx + PHP-FPM + Queue Worker via Supervisor..."
exec /usr/bin/supervisord -c /etc/supervisord.conf
