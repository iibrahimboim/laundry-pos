#!/bin/sh
set -e

PORT="${PORT:-8080}"

# Bind Apache to Render's dynamic $PORT
sed -i "s/Listen 80/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

# Clear stale caches, then warm caches for production
php artisan config:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Ensure storage permissions remain valid
chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

# Run database migrations when DB_HOST is configured
if [ -n "${DB_HOST}" ]; then
    echo "Running database migrations..."
    php artisan migrate --force || echo "Warning: migration failed; check DB connection/TLS settings."

    # Optional initial seed (set RUN_SEED=true only on first deploy, then remove/set false)
    if [ "${RUN_SEED}" = "true" ]; then
        echo "Running database seeders..."
        php artisan db:seed --force || echo "Warning: seeding failed."
    fi
fi

# Start Apache in foreground
exec apache2-foreground
