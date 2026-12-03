#!/usr/bin/env bash
# Database backup. Requires DB_HOST, DB_NAME, DB_USER, DB_PASS in the environment.
# Output goes to a folder OUTSIDE public/ so it cannot be downloaded from the web.
set -euo pipefail
OUT_DIR="${BACKUP_DIR:-$HOME/frost-backups}"
mkdir -p "$OUT_DIR"
STAMP=$(date +%Y%m%d-%H%M%S)
MYSQL_PWD="$DB_PASS" mysqldump -h "$DB_HOST" -u "$DB_USER" --single-transaction --routines "$DB_NAME" \
  | gzip > "$OUT_DIR/frost-$STAMP.sql.gz"
echo "Backup written: $OUT_DIR/frost-$STAMP.sql.gz"
# Keep the last 14 backups
ls -1t "$OUT_DIR"/frost-*.sql.gz | tail -n +15 | xargs -r rm --
