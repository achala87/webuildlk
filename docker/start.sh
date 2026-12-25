#!/bin/sh
# The SQLite database, uploaded images and app key live on the Railway volume mounted at /data.
set -e
[ -n "$RAILWAY_VOLUME_MOUNT_PATH" ] || [ -n "$ALLOW_NO_VOLUME" ] || { echo "Attach a volume at /data first."; exit 1; }
PORT="${PORT:-8080}"
mkdir -p /data/uploads/image/articles
if [ ! -f /data/.imported ]; then
  echo "Waiting for the data import"
  php -d memory_limit=256M -d post_max_size=64M -S "0.0.0.0:$PORT" docker/import.php &
  pid=$!
  while [ ! -f /data/.imported ]; do sleep 1; done
  sleep 1; kill $pid; wait $pid 2>/dev/null || true
fi
[ -s /data/app.key ] || (umask 077; php artisan key:generate --show > /data/app.key)
APP_KEY="$(cat /data/app.key)"; export APP_KEY
[ -L storage/app/public ] || mv storage/app/public storage/app/public.image
ln -sfn /data/uploads storage/app/public
ln -sfn /data/uploads public/storage
mkdir -p storage/logs storage/framework/cache/data storage/framework/sessions storage/framework/views
php artisan migrate --force
php artisan optimize || php artisan optimize:clear
exec frankenphp php-server --root public --listen ":$PORT"
