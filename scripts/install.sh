#!/usr/bin/env bash
# One-shot installer for local development.
#
# Usage:  ./scripts/install.sh
set -euo pipefail

cd "$(dirname "$0")/.."

if [[ ! -f .env ]]; then
    cp .env.example .env
    echo "→ Copied .env.example to .env"
fi

if command -v composer >/dev/null 2>&1; then
    composer install --no-interaction --prefer-dist || true
else
    echo "[warn] composer not found; skipping PHPMailer install. SMTP will be disabled."
fi

if command -v mysql >/dev/null 2>&1; then
    set +e
    # shellcheck disable=SC1091
    source .env
    set -e
    if [[ -n "${DB_USER:-}" ]]; then
        mysql -h "${DB_HOST:-localhost}" -P "${DB_PORT:-3306}" -u "$DB_USER" \
            ${DB_PASS:+-p"$DB_PASS"} < db/schema.sql \
            && echo "→ Database schema imported"
    fi
else
    echo "[warn] mysql CLI not found; skipping schema import."
fi

echo
echo "→ Serve with:"
echo "    php -S localhost:8000 -t public"
