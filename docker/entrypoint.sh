#!/bin/sh
set -e

echo "🚀 Smart Campus – Container starting..."

# ── Wait for MySQL to be ready ───────────────────────────────
DB_HOST="${DB_HOST:-db}"
DB_PORT="${DB_PORT:-3306}"
RETRY=30

echo "⏳ Waiting for MySQL at ${DB_HOST}:${DB_PORT}..."
while ! php -r "new PDO('mysql:host=${DB_HOST};port=${DB_PORT}', '${DB_USERNAME:-root}', '${DB_PASSWORD:-}');" 2>/dev/null; do
    RETRY=$((RETRY - 1))
    if [ $RETRY -le 0 ]; then
        echo "❌ MySQL not available after 30 attempts. Exiting."
        exit 1
    fi
    echo "   ... retrying ($RETRY left)"
    sleep 2
done
echo "✅ MySQL is ready."

# ── Generate APP_KEY if missing ──────────────────────────────
if [ -z "$APP_KEY" ]; then
    echo "🔑 Generating application key..."
    php artisan key:generate --force
fi

# ── Run migrations ───────────────────────────────────────────
echo "🗄️  Running migrations..."
php artisan migrate --force

# ── Storage link ─────────────────────────────────────────────
if [ ! -L /var/www/public/storage ]; then
    echo "🔗 Creating storage symlink..."
    php artisan storage:link
fi

# ── Cache (production only) ──────────────────────────────────
if [ "${APP_ENV}" = "production" ]; then
    echo "⚡ Caching config, routes, and views for production..."
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
fi

echo "✅ Setup complete. Starting PHP-FPM..."
exec "$@"
