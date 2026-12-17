#!/usr/bin/env bash
set -e
cd /var/www/html

# Only the web container does bootstrap work
if [ "$1" = "apache2-foreground" ]; then
  if [ -z "$APP_KEY" ]; then
    echo "ERROR: APP_KEY is not set. Generate one with: docker compose run --rm app php artisan key:generate --show" >&2
    exit 1
  fi

  if [ "${DB_CONNECTION:-mysql}" = "mysql" ]; then
    echo "Waiting for MySQL at ${DB_HOST}:${DB_PORT:-3306} ..."
    for i in $(seq 1 60); do
      if php -r 'try{new PDO("mysql:host=".getenv("DB_HOST").";port=".(getenv("DB_PORT")?:3306),getenv("DB_USERNAME"),getenv("DB_PASSWORD"));exit(0);}catch(Throwable $e){exit(1);}'; then
        break
      fi
      sleep 2
    done
  fi

  mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs storage/app/public
  php artisan storage:link --force >/dev/null 2>&1 || true
  php artisan migrate --force

  if [ "${SEED_DEMO:-false}" = "true" ]; then
    php artisan db:seed --class=SiteContentSeeder --force || true
  fi

  if [ -n "$ADMIN_EMAIL" ] && [ -n "$ADMIN_PASSWORD" ]; then
    php artisan app:create-admin "$ADMIN_EMAIL" "$ADMIN_PASSWORD" --name="${ADMIN_NAME:-Admin}" || true
  fi

  if [ "${APP_ENV}" = "production" ]; then
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
    php artisan filament:cache-components 2>/dev/null || true
  fi

  chown -R www-data:www-data storage bootstrap/cache
fi

exec docker-php-entrypoint "$@"
