#!/bin/sh
# Backup database PostgreSQL + foto laporan dari volume Docker.
# Pakai: sh scripts/backup.sh   (hasil di folder backups/)
set -e
STAMP=$(date +%Y%m%d-%H%M%S)
mkdir -p backups

echo "Backup database..."
docker compose exec -T db sh -c 'pg_dump -U "$POSTGRES_USER" -d "$POSTGRES_DB" --clean --if-exists' > "backups/db-$STAMP.sql"

echo "Backup foto dan storage aplikasi..."
docker compose exec -T app tar -czf - -C /var/www/html/storage/app . > "backups/storage-$STAMP.tar.gz"

echo "Selesai: backups/db-$STAMP.sql dan backups/storage-$STAMP.tar.gz"
