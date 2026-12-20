#!/usr/bin/env bash
# Deploy this working tree to the Alexandar Palace server.
#
#   scripts/deploy.sh staging       -> https://staging.aleksandarpalace.com.mk
#   scripts/deploy.sh production    -> https://aleksandarpalace.com.mk (asks for confirmation; -y skips it)
#
# Builds the Vite assets locally (the server has no Node), uploads every file git
# tracks or would track plus public/build, then runs ~/deploy.sh on the server
# (composer, migrations, caches, queue restart).
set -euo pipefail

SERVER=deploy@201.79.85.178
ENVIRONMENT=${1:-}
case "$ENVIRONMENT" in
    production|staging) ;;
    *) echo "Usage: $0 staging|production [-y]"; exit 1 ;;
esac
REMOTE_DIR=/var/www/alexandar-palace/$ENVIRONMENT

cd "$(dirname "$0")/.."

if [ "$ENVIRONMENT" = production ] && [ "${2:-}" != "-y" ]; then
    read -r -p "Deploy to PRODUCTION (aleksandarpalace.com.mk)? [y/N] " answer
    [ "$answer" = y ] || [ "$answer" = Y ] || exit 1
fi

revision=$(git rev-parse --short HEAD)
git diff --quiet HEAD -- && [ -z "$(git ls-files -o --exclude-standard)" ] || revision="$revision+local-changes"

npm run build

# Stage an exact copy of what gets deployed, so files deleted locally are deleted on the server too.
export_dir="${TMPDIR:-/tmp}/alexandar-palace-deploy-$ENVIRONMENT"
rm -rf "$export_dir"
mkdir -p "$export_dir"
# Tracked + new files, minus ones deleted in the working tree but not yet committed.
{ git ls-files -co --exclude-standard; find public/build -type f; } | sort -u \
    | comm -23 - <(git ls-files -d | sort) > "$export_dir.files"
rsync -a --files-from="$export_dir.files" ./ "$export_dir/"
echo "$revision $(date -u +%Y-%m-%dT%H:%M:%SZ)" > "$export_dir/REVISION"

# P = never delete these on the server: server-only files, admin uploads and the
# WebP variants images:responsive generates for them.
rsync -az --delete \
    --filter='P /.env' --filter='P /vendor/' --filter='P /storage/' \
    --filter='P /bootstrap/cache/' --filter='P /public/storage' \
    --filter='P /public/assets/paradise/uploads/' --filter='P /public/assets/paradise/responsive/' \
    "$export_dir/" "$SERVER:$REMOTE_DIR/"

ssh "$SERVER" "~/deploy.sh $ENVIRONMENT"
