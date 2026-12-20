#!/usr/bin/env bash
# Runs on the server, from the environment's own git checkout (/var/www/alexandar-palace/<env>).
# ~/deploy.sh is a wrapper around it, and each checkout's post-merge hook calls it after `git pull`.
#
#   ~/deploy.sh production|staging [branch [commit]]   fetch and check out the commit (default: the
#                                                      branch's latest), then finish the deploy
#   ~/deploy.sh production|staging --after-pull        finish a deploy: build, composer, migrations,
#                                                      caches, queue restart (the post-merge hook)
#
# The server has no Node, so the frontend is built on a developer machine: scripts/deploy.sh uploads
# public/build to ~/builds/<env>/ and the commit it was built from to ~/builds/<env>.commit.
#
# Everything runs inside main() so a checkout that rewrites this file can't affect the running copy.
set -euo pipefail

main() {
    case "${1:-}" in
        production) PHP_USER=www-data ;;
        staging)    PHP_USER=www-staging ;;
        *) echo "Usage: $0 production|staging [branch [commit]] | --after-pull"; exit 1 ;;
    esac
    local env=$1 app=/var/www/alexandar-palace/$1
    # Git sets these for hooks; they would confuse the git commands below.
    unset GIT_DIR GIT_WORK_TREE GIT_INDEX_FILE
    cd "$app"

    if [ -z "${ALEXANDAR_DEPLOY_LOCKED:-}" ]; then
        exec 9>"/tmp/alexandar-deploy-$env.lock"
        flock -n 9 || { echo "Another $env deploy is running."; exit 1; }
        export ALEXANDAR_DEPLOY_LOCKED=1
    fi

    if [ "${2:-}" = --after-pull ]; then
        after_pull "$env" "$app"
    else
        checkout "$env" "$app" "${2:-}" "${3:-}"
        # Finish with the script as it is in the new commit.
        exec bash "$app/scripts/server/deploy.sh" "$env" --after-pull
    fi
}

checkout() {
    local env=$1 app=$2 branch=${3:-$(git rev-parse --abbrev-ref HEAD)} commit=${4:-}
    if [ "$env" = production ] && [ "$branch" != main ]; then
        echo "Production deploys main, not $branch."; exit 1
    fi
    if [ -n "$(git status --porcelain --untracked-files=no)" ]; then
        echo "The $env checkout has local changes; commit them from your machine instead:"
        git status --short --untracked-files=no
        exit 1
    fi

    git fetch --quiet origin "$branch"
    local target=${commit:-origin/$branch}
    git rev-parse --quiet --verify "$target^{commit}" >/dev/null || { echo "Unknown commit $target (pushed?)."; exit 1; }
    git checkout --quiet -B "$branch" "$target"
    git branch --quiet --set-upstream-to="origin/$branch"
    echo "Checked out $branch at $(git log -1 --format='%h %s')"
}

after_pull() {
    local env=$1 app=$2 queue="alexandar-queue-$1"
    [ -f .env ] || { echo "$app/.env is missing."; exit 1; }

    php artisan down --retry=15 2>/dev/null || true
    trap 'php artisan up' EXIT

    # Code is read-only for PHP; only storage/ and bootstrap/cache are writable.
    sudo chown -R deploy:"$PHP_USER" "$app"
    chmod 640 .env
    # Admin media uploads live in public/assets/paradise/uploads, so PHP may write there too.
    local writable="storage bootstrap/cache public/assets/paradise/uploads"
    mkdir -p storage/framework/{cache/data,sessions,views} storage/logs storage/app/public storage/app/private bootstrap/cache public/assets/paradise/uploads
    sudo setfacl -R  -m u:"$PHP_USER":rwX -m u:deploy:rwX $writable
    sudo setfacl -dR -m u:"$PHP_USER":rwX -m u:deploy:rwX $writable

    # Frontend: the latest build uploaded by scripts/deploy.sh.
    local builds=~/builds/$env
    [ -f "$builds/manifest.json" ] && rsync -a --delete "$builds/" public/build/
    [ -f public/build/manifest.json ] || { echo "public/build is missing: run scripts/deploy.sh $env from your machine."; exit 1; }
    local built
    built=$(cat "$builds.commit" 2>/dev/null || true)
    if [ -z "$built" ] || ! git diff --quiet "$built" HEAD -- resources vite.config.js package.json package-lock.json 2>/dev/null; then
        echo
        echo "WARNING: the frontend changed since the uploaded build (${built:0:7}), so CSS/JS changes are not live yet."
        echo "         Run scripts/deploy.sh $env from your machine to build and upload them."
        echo
    fi

    composer install --no-dev --optimize-autoloader --no-interaction --prefer-dist
    php artisan migrate --force
    [ -L public/storage ] || php artisan storage:link
    # WebP variants for hero images, including ones uploaded in the admin since the last deploy.
    php artisan images:responsive
    php artisan optimize

    php artisan queue:restart
    sudo systemctl enable --now "$queue" >/dev/null 2>&1
    sudo systemctl restart "$queue"
    sudo systemctl reload php8.4-fpm

    echo "$(git rev-parse --short HEAD) $(date -u +%Y-%m-%dT%H:%M:%SZ)" > REVISION
    echo "Deployed $env: $(git log -1 --format='%h %s')"
}

main "$@"; exit
