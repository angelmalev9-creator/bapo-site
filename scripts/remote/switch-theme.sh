#!/usr/bin/env bash
# Превключва към новата тема (switch) или връща старата (rollback). Изпълнява се по SSH от GitHub Actions.
set -euo pipefail
fail() { echo "ГРЕШКА: $*" >&2; exit 1; }
: "${WP_PATH:?}" "${ACTION:?}"
WP_PATH="${WP_PATH/#\~/$HOME}"
[ -f "$WP_PATH/wp-config.php" ] || fail "Няма WordPress в $WP_PATH"

if command -v wp >/dev/null 2>&1; then WPCLI=(wp); else
  [ -f "$HOME/wp-cli.phar" ] || curl -fsSL -o "$HOME/wp-cli.phar" https://raw.githubusercontent.com/wp-cli/builds/gh-pages/phar/wp-cli.phar
  WPCLI=(php "$HOME/wp-cli.phar")
fi
W() { "${WPCLI[@]}" --path="$WP_PATH" "$@"; }

ELEMENTOR_STACK="elementor-pro jet-elements jet-menu jet-tricks elementor"

case "$ACTION" in
  switch)
    W theme is-installed bapo || fail "Темата „bapo“ не е качена — пуснете първо „Деплой“."
    W plugin is-installed bapo-core || fail "Плъгинът „bapo-core“ не е качен — пуснете първо „Деплой“."
    CURRENT="$(W theme list --status=active --field=name)"
    if [ "$CURRENT" != "bapo" ]; then W option update bapo_previous_theme "$CURRENT"; fi
    W plugin activate bapo-core
    W theme activate bapo
    W bapo setup
    W bapo migrate
    ACTIVE="$(W plugin list --status=active --field=name)"
    OFF=""
    for p in $ELEMENTOR_STACK; do if grep -qx "$p" <<<"$ACTIVE"; then OFF="$OFF $p"; fi; done
    if [ -n "$OFF" ]; then
      W option update bapo_deactivated_plugins "${OFF# }"
      W plugin deactivate $OFF
    fi
    W rewrite flush
    W cache flush >/dev/null 2>&1 || true
    echo "Новата тема е активна. Изключени: ${OFF:- няма}"
    ;;
  rollback)
    if W plugin is-active bapo-core; then W bapo restore --all || true; fi
    PREV="$(W option get bapo_previous_theme 2>/dev/null || true)"
    PREV="${PREV:-${OLD_THEME:-BDG WP Theme}}"
    DEACT="$(W option get bapo_deactivated_plugins 2>/dev/null || true)"
    DEACT="${DEACT:-elementor elementor-pro jet-elements jet-menu jet-tricks}"
    # Elementor трябва да е първи.
    ORDERED=""; for p in elementor elementor-pro jet-elements jet-menu jet-tricks; do if grep -qw "$p" <<<"$DEACT"; then ORDERED="$ORDERED $p"; fi; done
    [ -n "$ORDERED" ] && W plugin activate $ORDERED
    W theme activate "$PREV"
    W rewrite flush
    W cache flush >/dev/null 2>&1 || true
    echo "Върната е темата „$PREV“ и старото съдържание."
    ;;
  *) fail "Непознато действие: $ACTION" ;;
esac
