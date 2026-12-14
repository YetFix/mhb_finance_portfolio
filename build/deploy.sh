#!/usr/bin/env bash
#
# Build upload-ready zips for cPanel shared hosting WITHOUT Terminal/SSH (see DEPLOY.md).
#
#   bash build/deploy.sh https://mhbcon.com cpaneluser            # first install
#   bash build/deploy.sh https://mhbcon.com cpaneluser --update   # later code updates
#
# Output (next to the project folder, never inside it):
#   ../deploy/mhb.zip          -> extract in the hosting home folder (/home/<user>)  => /home/<user>/mhb
#   ../deploy/public_html.zip  -> extract inside /home/<user>/public_html
#
# --update leaves out the database and .env so the live data and settings are not overwritten.
set -euo pipefail

DOMAIN="${1:-}"
CPUSER="${2:-}"
MODE="${3:-}"
if [[ -z "$DOMAIN" || -z "$CPUSER" || "$DOMAIN" != http* ]]; then
    echo "Usage: bash build/deploy.sh https://your-domain.com cpanel-username [--update]" >&2
    exit 1
fi
DOMAIN="${DOMAIN%/}"
APP_DIR_NAME="mhb"

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
OUT="$(cd "$ROOT/.." && pwd)/deploy"
STAGE="$(mktemp -d)"
trap 'rm -rf "$STAGE"' EXIT
APP="$STAGE/$APP_DIR_NAME"
WEB="$STAGE/public_html"

echo "• Copying project…"
mkdir -p "$APP" "$WEB"
rsync -a "$ROOT/" "$APP/" \
    --exclude '.DS_Store' \
    --exclude '/.git' --exclude '/node_modules' --exclude '/tests' --exclude '/build' \
    --exclude '/.env' --exclude '/.env.backup' --exclude '/.phpunit.result.cache' --exclude '/.phpunit.cache' \
    --exclude '/phpunit.xml' --exclude '/README.md' --exclude '/DEPLOY.md' --exclude '/database/*.backup*' \
    --exclude '/storage/logs/*.log' --exclude '/storage/debugbar/*.json' \
    --exclude '/storage/framework/views/*.php' --exclude '/storage/framework/cache/data/*' \
    --exclude '/storage/framework/sessions/*' --exclude '/storage/framework/testing' \
    --exclude '/bootstrap/cache/*.php' --exclude '/public/storage' --exclude '/public/hot'

echo "• Installing production packages (no dev tools)…"
(cd "$APP" && composer install --no-dev --optimize-autoloader --no-interaction --quiet)

echo "• Moving the public folder to public_html…"
cp -R "$APP/public/." "$WEB/"
rm -rf "$APP/public"
mkdir -p "$WEB/storage"
if [[ -d "$APP/storage/app/public" ]]; then
    cp -R "$APP/storage/app/public/." "$WEB/storage/"   # service icons etc.
    rm -rf "$APP/storage/app/public"
fi
mkdir -p "$APP/storage/app/public"

# Front controller: load the app from ../mhb and treat this folder as the public folder.
cat > "$WEB/index.php" <<PHP
<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

\$base = __DIR__.'/../$APP_DIR_NAME';

if (file_exists(\$maintenance = \$base.'/storage/framework/maintenance.php')) {
    require \$maintenance;
}

require \$base.'/vendor/autoload.php';

/** @var Application \$app */
\$app = require_once \$base.'/bootstrap/app.php';
\$app->usePublicPath(__DIR__);

\$app->handleRequest(Request::capture());
PHP

# Force HTTPS (insert right after "RewriteEngine On").
python3 - "$WEB/.htaccess" <<'PY'
import sys
p = sys.argv[1]
s = open(p).read()
rule = """RewriteEngine On

# Always use HTTPS
RewriteCond %{HTTPS} !=on
RewriteCond %{HTTP:X-Forwarded-Proto} !https
RewriteRule ^ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
"""
if "Always use HTTPS" not in s:
    s = s.replace("RewriteEngine On\n", rule, 1)
open(p, "w").write(s)
PY

if [[ "$MODE" == "--update" ]]; then
    echo "• Update build: leaving out the database and .env (the live ones are kept)."
    rm -f "$APP/database/database.sqlite"
else
    echo "• Writing the production .env…"
    KEY="base64:$(php -r 'echo base64_encode(random_bytes(32));')"
    ADMINS="$(sqlite3 "$ROOT/database/database.sqlite" "select group_concat(email, ',') from users" 2>/dev/null || true)"
    cat > "$APP/.env" <<ENV
APP_NAME="MHBCon"
APP_ENV=production
APP_KEY=$KEY
APP_DEBUG=false
APP_URL=$DOMAIN

APP_LOCALE=en
APP_FALLBACK_LOCALE=en
APP_FAKER_LOCALE=en_US
APP_MAINTENANCE_DRIVER=file
BCRYPT_ROUNDS=12

LOG_CHANNEL=stack
LOG_STACK=single
LOG_LEVEL=error

# SQLite: the file is mhb/database/database.sqlite (no DB_DATABASE needed).
DB_CONNECTION=sqlite

SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
SESSION_PATH=/
SESSION_DOMAIN=null
SESSION_SECURE_COOKIE=true

BROADCAST_CONNECTION=log
FILESYSTEM_DISK=local
QUEUE_CONNECTION=database
CACHE_STORE=database

# Uploaded images/files go straight into the web folder (no symlink needed).
PUBLIC_STORAGE_ROOT=/home/$CPUSER/public_html/storage

MAIL_MAILER=log
MAIL_FROM_ADDRESS="business@mhbcon.com"
MAIL_FROM_NAME="\${APP_NAME}"

# Who may log in to /admin (comma-separated). Add the client's login email here.
ADMIN_EMAILS=$ADMINS
ENV
    cp "$ROOT/database/database.sqlite" "$APP/database/database.sqlite"
fi

echo "• Zipping…"
mkdir -p "$OUT"
rm -f "$OUT/mhb.zip" "$OUT/public_html.zip"
(cd "$STAGE" && zip -qry "$OUT/mhb.zip" "$APP_DIR_NAME" -x '*.DS_Store')
(cd "$WEB" && zip -qry "$OUT/public_html.zip" . -x '*.DS_Store')

echo
echo "Done:"
ls -lh "$OUT"/*.zip | awk '{print "  " $5 "  " $9}'
echo
echo "Next: follow DEPLOY.md, step 4 (upload & extract)."
