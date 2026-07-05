#!/bin/sh
set -e

echo "Container started successfully"

echo "Clearing Laravel cache"
php artisan optimize:clear

echo "Caching Laravel config"
php artisan config:cache

echo "Running migrations"
php artisan migrate --force

echo "Starting PHP-FPM"
php-fpm -D

echo "Starting Reverb"
php artisan reverb:start --host=0.0.0.0 --port=8080 &

echo "Starting Nginx"
nginx -g "daemon off;"