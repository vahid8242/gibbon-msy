FROM php:8.3-apache

RUN apt-get update && apt-get install -y \
    libicu-dev \
    libzip-dev \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    libxml2-dev \
    libonig-dev \
    libcurl4-openssl-dev \
    locales \
    && docker-php-ext-configure gd \
       --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" \
       mysqli pdo_mysql gd intl zip gettext mbstring curl xml \
    && a2enmod rewrite \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/* \
    && localedef -i fr_FR -f UTF-8 fr_FR.utf8

ENV LANG=fr_FR.utf8 \
    LANGUAGE=fr_FR \
    LC_ALL=fr_FR.utf8

RUN { \
    echo 'memory_limit=512M'; \
    echo 'max_execution_time=120'; \
    echo 'max_input_vars=8000'; \
    echo 'upload_max_filesize=20M'; \
    echo 'post_max_size=25M'; \
    echo 'max_file_uploads=300'; \
    echo 'allow_url_fopen=On'; \
    echo 'date.timezone=Africa/Brazzaville'; \
    echo 'display_errors=Off'; \
    echo 'log_errors=On'; \
} > /usr/local/etc/php/conf.d/gibbon.ini

RUN printf '%s\n' \
    '<Directory /var/www/html>' \
    '    AllowOverride All' \
    '    Require all granted' \
    '</Directory>' \
    > /etc/apache2/conf-available/gibbon.conf \
    && a2enconf gibbon

WORKDIR /var/www/html
