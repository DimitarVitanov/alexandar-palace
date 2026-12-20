#!/usr/bin/env bash
# Deploy the current commit to the Alexandar Palace server.
#
#   scripts/deploy.sh staging       -> https://staging.aleksandarpalace.com.mk.aleksandarpalace.com.mk (current branch)
#   scripts/deploy.sh production    -> https://aleksandarpalace.com.mk (main only; asks for confirmation, -y skips it)
#
# Both environments on the server are git checkouts of this repo. This pushes the branch,
# builds the Vite assets locally (the server has no Node), uploads them to ~/builds/<env>/,
# then runs ~/deploy.sh on the server (scripts/server/deploy.sh): check out the commit,
# move the build into place, composer, migrations, caches, queue restart.
#
# `git pull` in a server checkout also deploys (a post-merge hook finishes the job), but it
# can't rebuild CSS/JS; it warns when those changed and need this script.
set -euo pipefail

SERVER=deploy@201.79.85.178
ENVIRONMENT=${1:-}
case "$ENVIRONMENT" in
    production|staging) ;;
    *) echo "Usage: $0 staging|production [-y]"; exit 1 ;;
esac

cd "$(dirname "$0")/.."

branch=$(git rev-parse --abbrev-ref HEAD)
[ "$branch" != HEAD ] || { echo "Detached HEAD: check out a branch first."; exit 1; }
if [ "$ENVIRONMENT" = production ] && [ "$branch" != main ]; then
    echo "Production deploys main; you are on $branch."; exit 1
fi
if [ -n "$(git status --porcelain)" ]; then
    echo "Only committed code is deployed. Commit or stash these first:"
    git status --short
    exit 1
fi

if [ "$ENVIRONMENT" = production ] && [ "${2:-}" != "-y" ]; then
    read -r -p "Deploy $(git log -1 --format='%h %s') to PRODUCTION (aleksandarpalace.com.mk)? [y/N] " answer
    [ "$answer" = y ] || [ "$answer" = Y ] || exit 1
fi

commit=$(git rev-parse HEAD)
git push origin "$branch"

npm run build
rsync -az --delete public/build/ "$SERVER:builds/$ENVIRONMENT/"
ssh "$SERVER" "echo $commit > ~/builds/$ENVIRONMENT.commit && ~/deploy.sh $ENVIRONMENT $branch $commit"
