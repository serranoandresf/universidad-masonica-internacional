#!/bin/sh
set -eu
MOODLE_DIR=/var/www/moodle
DATAROOT="${MOODLE_DATAROOT:-/var/moodledata}"
SCRIPTS=/usr/local/share/umi/scripts
log() { printf '[umi-entrypoint] %s\n' "$*"; }
as_www() { setpriv --reuid=www-data --regid=www-data --init-groups -- "$@"; }

if [ "$*" != "apache2-foreground" ]; then exec "$@"; fi

: "${MOODLE_URL:?MOODLE_URL must be the public HTTPS URL of the campus}"
case "$MOODLE_URL" in https://*) ;; *) log "MOODLE_URL must start with https://"; exit 1 ;; esac
: "${MOODLE_DB_HOST:?MOODLE_DB_HOST is required}"
: "${MOODLE_ADMIN_EMAIL:?MOODLE_ADMIN_EMAIL is required}"

mkdir -p "$DATAROOT" /var/cache/moodle
rmdir "$DATAROOT/lost+found" 2>/dev/null || true
chown -R www-data:www-data "$DATAROOT" /var/cache/moodle
chmod 2770 "$DATAROOT"

log "checking PostgreSQL availability"
as_www php "$SCRIPTS/umi-db.php" wait

set +e
as_www php "$SCRIPTS/umi-db.php" installed
installed=$?
set -e

case "$installed" in
    0)
        log "existing Moodle database detected"
        set +e
        as_www php "$MOODLE_DIR/admin/cli/upgrade.php" --is-pending >/dev/null 2>&1
        pending=$?
        set -e
        if [ "$pending" -eq 2 ]; then
            log "Moodle upgrade pending; applying upgrade"
            as_www php "$MOODLE_DIR/admin/cli/upgrade.php" --non-interactive
        else
            log "Moodle database is current"
        fi
        ;;
    3)
        : "${MOODLE_ADMIN_PASSWORD:?MOODLE_ADMIN_PASSWORD must be generated in Railway variables}"
        log "empty database detected; installing Moodle in Spanish"
        as_www php "$MOODLE_DIR/admin/cli/install_database.php" \
            --agree-license \
            --lang="${MOODLE_LANG:-es}" \
            --adminuser="${MOODLE_ADMIN_USER:-admin}" \
            --adminpass="$MOODLE_ADMIN_PASSWORD" \
            --adminemail="$MOODLE_ADMIN_EMAIL" \
            --fullname="${MOODLE_SITE_NAME:-Universidad Masónica Internacional}" \
            --shortname="${MOODLE_SITE_SHORTNAME:-UMI}" \
            --supportemail="$MOODLE_ADMIN_EMAIL"
        log "Moodle installation completed"
        ;;
    *)
        log "could not determine whether Moodle is installed; stopping safely"
        exit 1
        ;;
esac

if [ "${MOODLE_CRON_ENABLED:-true}" = "true" ]; then
    as_www /usr/local/bin/umi-cron-loop.sh &
    log "Moodle cron scheduler started"
else
    log "Moodle cron scheduler is disabled"
fi

# Keep the site-level default timezone aligned with the institutional timezone.
as_www php "$MOODLE_DIR/admin/cli/cfg.php" --name=timezone --set=America/Bogota

exec docker-php-entrypoint "$@"
