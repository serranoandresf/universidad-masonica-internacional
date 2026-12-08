#!/bin/sh
set -u
INTERVAL="${MOODLE_CRON_INTERVAL:-60}"
MAX_RUNNERS="${MOODLE_CRON_MAX_RUNNERS:-3}"
KEEPALIVE="${MOODLE_CRON_KEEPALIVE:-180}"
CRON=/var/www/moodle/admin/cli/cron.php

case "$INTERVAL" in ''|*[!0-9]*) INTERVAL=60 ;; esac
case "$MAX_RUNNERS" in ''|*[!0-9]*) MAX_RUNNERS=3 ;; esac
case "$KEEPALIVE" in ''|*[!0-9]*) KEEPALIVE=180 ;; esac
[ "$INTERVAL" -lt 30 ] && INTERVAL=30
[ "$MAX_RUNNERS" -lt 1 ] && MAX_RUNNERS=1

count_runners() {
    grep -las 'admin/cli/cro[n][.]php' /proc/[0-9]*/cmdline 2>/dev/null | wc -l
}
run_once() {
    if [ "${MOODLE_CRON_VERBOSE:-false}" = "true" ]; then
        php "$CRON" --keep-alive="$KEEPALIVE"
    else
        php "$CRON" --keep-alive="$KEEPALIVE" >/dev/null 2>&1
    fi
    status=$?
    [ "$status" -ne 0 ] && echo "[umi-cron] cron.php exited with status $status"
    return 0
}
echo "[umi-cron] scheduling every ${INTERVAL}s; maximum concurrent runs $MAX_RUNNERS"
while :; do
    if [ "$(count_runners)" -lt "$MAX_RUNNERS" ]; then
        run_once &
    else
        echo "[umi-cron] maximum concurrent cron runs reached; skipping this cycle"
    fi
    sleep "$INTERVAL"
done
