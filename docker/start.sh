#!/bin/sh
# The SQLite database and uploaded images live on the Railway volume mounted at /data.
set -e
mkdir -p /data/uploads/image/articles
[ -f "$DB_DATABASE" ] || touch "$DB_DATABASE"
rm -rf storage/app/public public/storage
ln -s /data/uploads storage/app/public
ln -s /data/uploads public/storage
php artisan migrate --force
php artisan optimize || echo "optimize skipped"
exec frankenphp php-server --root public --listen ":${PORT:-8080}"
