#!/usr/bin/env bash
set -euo pipefail
if [[ "$OSTYPE" == msys* || "$OSTYPE" == cygwin* ]]; then
    exec "${PHP_BIN:-php}" "$(dirname "$0")/export_db.php"
fi
root="$(cd "$(dirname "$0")/.." && pwd)"
mkdir -p "$root/var/evidence"
# Configure private credentials using mysql_config_editor; do not put passwords here.
"${MYSQLDUMP_BIN:-mysqldump}" \
    --host="${DB_HOST:-127.0.0.1}" --port="${DB_PORT:-3306}" \
    --user="${DB_USERNAME:-root}" --no-tablespaces --single-transaction \
    --result-file="$root/var/evidence/database.sql" "${DB_DATABASE:-bookblog_mvp}"
