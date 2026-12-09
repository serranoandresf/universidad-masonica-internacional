# UMI Moodle campus — official Moodle release on the official PHP Apache image.
ARG PHP_IMAGE_TAG=8.4.28-apache-trixie
ARG COMPOSER_IMAGE_TAG=2.10.3

FROM composer:${COMPOSER_IMAGE_TAG} AS composer
FROM php:${PHP_IMAGE_TAG}

ARG MOODLE_VERSION=5.3.2
ARG MOODLE_BRANCH=503
ARG MOODLE_SHA256=69ba3599264548129277efa3cc1a728c866d05e6ed67d810b4c04f2986b6d9ce
ARG PHPREDIS_VERSION=6.3.0

RUN set -eux; \
    apt-get update; \
    apt-get install -y --no-install-recommends \
        ghostscript poppler-utils locales util-linux curl ca-certificates \
        libpq-dev libicu-dev libzip-dev libpng-dev libjpeg62-turbo-dev \
        libfreetype6-dev libwebp-dev libxml2-dev; \
    sed -i -e 's/^# *\(en_AU.UTF-8\)/\1/' -e 's/^# *\(en_US.UTF-8\)/\1/' /etc/locale.gen; \
    locale-gen; \
    docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp; \
    docker-php-ext-install -j"$(nproc)" pgsql intl zip gd soap exif opcache; \
    pecl install "redis-${PHPREDIS_VERSION}"; \
    docker-php-ext-enable redis; \
    for ext in pgsql intl zip gd soap exif redis sodium "Zend OPcache"; do php -m | grep -qx "$ext"; done; \
    rm -rf /var/lib/apt/lists/*

COPY --from=composer /usr/bin/composer /usr/local/bin/composer
RUN set -eux; \
    curl -fsSL -o /tmp/moodle.tgz \
        "https://download.moodle.org/download.php/direct/stable${MOODLE_BRANCH}/moodle-${MOODLE_VERSION}.tgz"; \
    echo "${MOODLE_SHA256}  /tmp/moodle.tgz" | sha256sum -c -; \
    mkdir -p /var/www; \
    tar -xzf /tmp/moodle.tgz -C /var/www; \
    rm /tmp/moodle.tgz; \
    test -f /var/www/moodle/public/version.php; \
    cd /var/www/moodle; \
    COMPOSER_ALLOW_SUPERUSER=1 COMPOSER_HOME=/tmp/composer composer install \
        --no-dev --classmap-authoritative --no-interaction --no-progress; \
    rm -rf /tmp/composer; \
    test -f /var/www/moodle/vendor/autoload.php; \
    mkdir -p /var/moodledata /var/cache/moodle; \
    chown www-data:www-data /var/moodledata /var/cache/moodle

ENV MOODLE_LANG=es \
    MOODLE_SITE_NAME="Universidad Masónica Internacional" \
    MOODLE_SITE_SHORTNAME=UMI \
    PHP_TIMEZONE=America/Bogota \
    PHP_MEMORY_LIMIT=256M \
    PHP_UPLOAD_MAX_FILESIZE=128M \
    PHP_POST_MAX_SIZE=130M \
    PHP_MAX_EXECUTION_TIME=300 \
    PHP_MAX_INPUT_VARS=5000 \
    MOODLE_DATAROOT=/var/moodledata \
    MOODLE_CRON_ENABLED=true \
    MOODLE_CRON_INTERVAL=60 \
    MOODLE_CRON_MAX_RUNNERS=3 \
    MOODLE_CRON_KEEPALIVE=180

COPY config/zz-moodle.ini /usr/local/etc/php/conf.d/zz-moodle.ini
COPY config/moodle-vhost.conf /etc/apache2/sites-available/000-default.conf
COPY config/mpm_prefork.conf /etc/apache2/mods-available/mpm_prefork.conf
COPY config/healthz.php /usr/local/share/umi/health/healthz.php
COPY config/config.php /var/www/moodle/config.php
COPY scripts/ /usr/local/share/umi/scripts/
COPY overlay/ /var/www/moodle/
COPY plugins/mod_umivideo/ /var/www/moodle/public/mod/umivideo/


RUN set -eux; \
    install -m 0755 /usr/local/share/umi/scripts/umi-entrypoint.sh /usr/local/bin/umi-entrypoint.sh; \
    install -m 0755 /usr/local/share/umi/scripts/umi-cron-loop.sh /usr/local/bin/umi-cron-loop.sh; \
    rm -f /etc/apache2/mods-enabled/mpm_*.load /etc/apache2/mods-enabled/mpm_*.conf; \
    a2enmod -q mpm_prefork expires headers rewrite; \
    test "$(find /etc/apache2/mods-enabled -maxdepth 1 -name 'mpm_*.load' | wc -l)" = "1"; \
    chown -R root:root /var/www/moodle; \
    chmod -R go-w /var/www/moodle; \
    php -l /var/www/moodle/config.php; \
    for f in /usr/local/share/umi/scripts/*.php /usr/local/share/umi/health/*.php; do php -l "$f"; done; \
    test -d /var/www/moodle/public/mod/umivideo; \
    find /var/www/moodle/public/mod/umivideo -type f -name '*.php' -print0 | xargs -0 -n1 php -l; \
    php -r '$xml = simplexml_load_file("/var/www/moodle/public/mod/umivideo/db/install.xml"); if (!$xml) { exit(1); }'; \
    test -f /var/www/moodle/public/mod/umivideo/backup/moodle2/backup_umivideo_stepslib.php; \
    test -f /var/www/moodle/public/mod/umivideo/backup/moodle2/restore_umivideo_stepslib.php; \
    grep -F "backup_umivideo_stepslib.php" /var/www/moodle/public/mod/umivideo/backup/moodle2/backup_umivideo_activity_task.class.php; \
    grep -F "restore_umivideo_stepslib.php" /var/www/moodle/public/mod/umivideo/backup/moodle2/restore_umivideo_activity_task.class.php; \
    test -f /var/www/moodle/public/mod/umivideo/classes/completion/custom_completion.php; \
    grep -F "annotate_files('mod_umivideo', 'video', 'id')" /var/www/moodle/public/mod/umivideo/backup/moodle2/backup_umivideo_stepslib.php; \
    grep -F "add_related_files('mod_umivideo', 'video', 'umivideo')" /var/www/moodle/public/mod/umivideo/backup/moodle2/restore_umivideo_stepslib.php; \
    php /var/www/moodle/public/mod/umivideo/tests/standalone_progress_test.php; \
    sh -n /usr/local/bin/umi-entrypoint.sh; \
    sh -n /usr/local/bin/umi-cron-loop.sh; \
    apache2ctl -t

WORKDIR /var/www/moodle
EXPOSE 80
ENTRYPOINT ["umi-entrypoint.sh"]
CMD ["apache2-foreground"]
