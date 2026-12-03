#!/usr/bin/env bash
#
# Copy the theme into a LocalWP site.
#
#   wp-theme/bin/sync-to-local.sh [site-folder] [--watch]
#
# site-folder  Folder name under ~/Local Sites (default: alzaytuna).
# --watch      Keep syncing on every change (needs `brew install fswatch`).
#
# The theme is copied, not symlinked: Local's "Push to WP Engine" uploads
# the files under app/public, and a symlink would push nothing.

set -euo pipefail

SITE="alzaytuna"
WATCH=0
for arg in "$@"; do
  case "$arg" in
    --watch) WATCH=1 ;;
    -h|--help) sed -n '3,12p' "$0" | sed 's/^# \{0,1\}//'; exit 0 ;;
    *) SITE="$arg" ;;
  esac
done

SRC="$(cd "$(dirname "$0")/../alzaytuna" && pwd)/"
PUBLIC="$HOME/Local Sites/$SITE/app/public"
DEST="$PUBLIC/wp-content/themes/alzaytuna/"

if [ ! -d "$PUBLIC/wp-content" ]; then
  echo "No LocalWP site at: $PUBLIC" >&2
  echo "Create it in Local first, or pass its folder name: $0 <site-folder>" >&2
  exit 1
fi

sync() {
  mkdir -p "$DEST"
  rsync -a --delete \
    --exclude '.DS_Store' \
    --exclude '.git' \
    --exclude 'node_modules' \
    "$SRC" "$DEST"
  echo "$(date +%H:%M:%S)  synced → $DEST"
}

sync

if [ "$WATCH" -eq 1 ]; then
  if ! command -v fswatch >/dev/null 2>&1; then
    echo "--watch needs fswatch: brew install fswatch" >&2
    exit 1
  fi
  echo "Watching $SRC (Ctrl+C to stop)"
  fswatch -o -l 0.5 "$SRC" | while read -r _; do sync; done
fi
