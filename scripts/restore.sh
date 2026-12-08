#!/bin/sh
# Pulihkan backup. Pakai: sh scripts/restore.sh backups/db-XXXX.sql backups/storage-XXXX.tar.gz
set -e
if [ -z "$1" ] || [ -z "$2" ]; then
    echo "Pakai: sh scripts/restore.sh <file-db.sql> <file-storage.tar.gz>"
    exit 1
fi

echo "Restore database dari $1 ..."
docker compose exec -T db sh -c 'psql -q -U "$POSTGRES_USER" -d "$POSTGRES_DB"' < "$1"

echo "Restore storage dari $2 ..."
docker compose exec -T app tar -xzf - -C /var/www/html/storage/app < "$2"

echo "Restore selesai."
