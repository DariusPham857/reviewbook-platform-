#!/usr/bin/env bash
set -euo pipefail
root="$(cd "$(dirname "$0")/.." && pwd)"
find "$root" -type f -name '*.php' -not -path '*/var/*' -not -path '*/PHPMailer/*' -print0 |
    while IFS= read -r -d '' file; do
        "${PHP_BIN:-php}" -l "$file"
    done
