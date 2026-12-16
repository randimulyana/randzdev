#!/bin/sh
set -eu

cd /var/www/html

if [ ! -f vendor/autoload.php ]; then
    composer install --no-interaction --prefer-dist
fi

# Wait for MySQL to accept connections before running migrations.
attempt=0
until php artisan migrate --force --no-interaction; do
    attempt=$((attempt + 1))

    if [ "$attempt" -ge 30 ]; then
        echo "Database is not ready after 30 attempts." >&2
        exit 1
    fi

    sleep 2
done

ln -sfn ../storage/app/public public/storage

php artisan db:seed --class=RolePermissionSeeder --force
php artisan db:seed --class=AdminUserSeeder --force

category_count=$(php artisan tinker --execute='echo \App\Models\Category::count();' 2>/dev/null | tr -d '[:space:]')

if [ "$category_count" = "0" ]; then
    php artisan db:seed --class=PortfolioContentSeeder --force
fi

exec php artisan serve --host=0.0.0.0 --port=8000 --no-reload
