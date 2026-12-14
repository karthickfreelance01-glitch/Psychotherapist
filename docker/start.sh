#!/bin/sh
set -e

# Render tells the container which port to listen on via $PORT
sed -ri "s/^Listen .*/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

if [ -z "$APP_KEY" ]; then
    echo "ERROR: APP_KEY is not set. Add it under Environment in the Render dashboard." >&2
    exit 1
fi

# Cache config/routes/views with the real environment variables
php artisan config:cache
php artisan route:cache
php artisan view:cache

exec apache2-foreground
