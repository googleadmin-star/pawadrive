#!/bin/bash
set -e

echo "Deploying PawaDrive..."

cd /var/www/pawadrive

git pull origin main

composer install --no-dev --optimize-autoloader

php artisan down --retry=60

php artisan migrate --force

php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

php artisan storage:link

php artisan queue:restart

php artisan up

echo "Deployment completed successfully!"
