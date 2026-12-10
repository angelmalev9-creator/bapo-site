#!/usr/bin/env bash
# Прави staging копие на живия сайт НА СЪЩИЯ СЪРВЪР. Изпълнява се по SSH от GitHub Actions.
# Живият сайт само се чете: файловете се копират, таблиците се копират с друг префикс в същата база.
set -euo pipefail

fail() { echo "ГРЕШКА: $*" >&2; exit 1; }
: "${LIVE_PATH:?}" "${STAGING_PATH:?}" "${LIVE_URL:?}" "${STAGING_URL:?}" "${STAGING_PREFIX:?}"
LIVE_PATH="${LIVE_PATH/#\~/$HOME}"; STAGING_PATH="${STAGING_PATH/#\~/$HOME}"
LIVE_PATH="${LIVE_PATH%/}"; STAGING_PATH="${STAGING_PATH%/}"

# --- WP-CLI (ако го няма на сървъра — сваля се в домашната папка)
if command -v wp >/dev/null 2>&1; then WPCLI=(wp); else
  [ -f "$HOME/wp-cli.phar" ] || curl -fsSL -o "$HOME/wp-cli.phar" https://raw.githubusercontent.com/wp-cli/builds/gh-pages/phar/wp-cli.phar
  WPCLI=(php "$HOME/wp-cli.phar")
fi
WPL() { "${WPCLI[@]}" --path="$LIVE_PATH" --skip-plugins --skip-themes "$@"; }
WPS() { "${WPCLI[@]}" --path="$STAGING_PATH" --skip-plugins --skip-themes "$@"; }

# --- проверки за безопасност
[ -f "$LIVE_PATH/wp-config.php" ] || fail "Няма WordPress в LIVE_PATH=$LIVE_PATH"
[ "$(cd "$LIVE_PATH" && pwd -P)" != "$(mkdir -p "$STAGING_PATH" && cd "$STAGING_PATH" && pwd -P)" ] || fail "LIVE_PATH и STAGING_PATH са една и съща папка"
LIVE_PREFIX="$(WPL config get table_prefix)"
[ -n "$LIVE_PREFIX" ] || fail "Не мога да прочета table_prefix на живия сайт"
[[ "$STAGING_PREFIX" =~ ^[a-z0-9_]+_$ ]] || fail "STAGING_PREFIX трябва да е като stg_"
[[ "$STAGING_PREFIX" != "$LIVE_PREFIX"* && "$LIVE_PREFIX" != "$STAGING_PREFIX"* ]] || fail "Префиксите $LIVE_PREFIX и $STAGING_PREFIX се застъпват"
echo "Live: $LIVE_PATH ($LIVE_PREFIX) → Staging: $STAGING_PATH ($STAGING_PREFIX)"

# --- 1) файлове
EXCLUDES=(--exclude 'wp-config.php' --exclude 'wp-content/updraft/' --exclude 'wp-content/cache/' --exclude 'wp-content/debug.log' --exclude '.well-known/')
case "$STAGING_PATH/" in "$LIVE_PATH/"*) REL="${STAGING_PATH#"$LIVE_PATH"/}"; EXCLUDES+=(--exclude "/$REL/");; esac
echo "1/5 Копиране на файловете…"
rsync -a --delete "${EXCLUDES[@]}" "$LIVE_PATH/" "$STAGING_PATH/"

# --- 2) wp-config за staging
echo "2/5 wp-config.php…"
cp "$LIVE_PATH/wp-config.php" "$STAGING_PATH/wp-config.php"
WPS config set table_prefix "$STAGING_PREFIX" --type=variable
WPS config set WP_HOME "$STAGING_URL" --type=constant
WPS config set WP_SITEURL "$STAGING_URL" --type=constant
WPS config set WP_ENVIRONMENT_TYPE staging --type=constant
WPS config set DISABLE_WP_CRON true --raw --type=constant
WPS config set WP_CACHE false --raw --type=constant

# --- 3) база: старите staging таблици вън, копие на живите с нов префикс
echo "3/5 Копиране на базата…"
OLD=$(WPS db query "SHOW TABLES LIKE '${STAGING_PREFIX//_/\\_}%'" --skip-column-names || true)
for t in $OLD; do WPS db query "DROP TABLE \`$t\`"; done
TABLES="$(WPL db tables --all-tables-with-prefix --format=csv)"
DUMP="$(mktemp "$HOME/.bapo-staging-XXXX.sql")"
trap 'rm -f "$DUMP"' EXIT
WPL db export "$DUMP" --tables="$TABLES" --quiet
sed -i "s/\`${LIVE_PREFIX}/\`${STAGING_PREFIX}/g" "$DUMP"
WPS db import "$DUMP" --quiet
N=${#LIVE_PREFIX}
WPS db query "UPDATE \`${STAGING_PREFIX}options\` SET option_name='${STAGING_PREFIX}user_roles' WHERE option_name='${LIVE_PREFIX}user_roles'"
WPS db query "UPDATE \`${STAGING_PREFIX}usermeta\` SET meta_key=CONCAT('${STAGING_PREFIX}', SUBSTRING(meta_key, $((N+1)))) WHERE meta_key LIKE '${LIVE_PREFIX//_/\\_}%'"

# --- 4) адреси
echo "4/5 Смяна на адресите $LIVE_URL → $STAGING_URL…"
WPS search-replace "$LIVE_URL" "$STAGING_URL" --all-tables-with-prefix --skip-columns=guid --report-changed-only
WPS search-replace "${LIVE_URL/https:\/\//https://www.}" "$STAGING_URL" --all-tables-with-prefix --skip-columns=guid --report-changed-only || true
WPS option update blog_public 0

# --- 5) край
echo "5/5 Готово."
WPS cache flush >/dev/null 2>&1 || true
echo "Staging: $STAGING_URL (имейлите са спрени, търсачките са блокирани от bapo-staging-guard)"
