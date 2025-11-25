
FROM php:8.2-apache

# Arguments for PHP configuration
ARG PHP_MEMORY_LIMIT=256M
ARG PHP_MAX_EXECUTION_TIME=30
ARG PHP_UPLOAD_MAX_FILESIZE=20M
ARG PHP_POST_MAX_SIZE=20M

# Use production PHP settings
RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

# Update and install dependencies
RUN apt-get update \
    && apt-get install -y --no-install-recommends \
       libpng-dev \
       libzip-dev \
       zlib1g-dev \
       libonig-dev \
       curl \
       sendmail \
       git \
    && rm -rf /var/lib/apt/lists/* \
    && docker-php-ext-install -j$(nproc) \
       mysqli \
       pdo \
       pdo_mysql \
       zip \
       mbstring \
       gd

# Install Xdebug
RUN pecl install xdebug \
    && docker-php-ext-enable xdebug

# Configure PHP
RUN echo "memory_limit = ${PHP_MEMORY_LIMIT}" >> /usr/local/etc/php/conf.d/docker-php-memory-limit.ini \
    && echo "max_execution_time = ${PHP_MAX_EXECUTION_TIME}" >> /usr/local/etc/php/conf.d/docker-php-max-execution-time.ini \
    && echo "upload_max_filesize = ${PHP_UPLOAD_MAX_FILESIZE}" >> /usr/local/etc/php/conf.d/docker-php-upload-max-filesize.ini \
    && echo "post_max_size = ${PHP_POST_MAX_SIZE}" >> /usr/local/etc/php/conf.d/docker-php-post-max-size.ini \
    && echo "zend_extension=$(find /usr/local/lib/php/extensions/ -name xdebug.so)" >> /usr/local/etc/php/conf.d/xdebug.ini \
    && echo "xdebug.mode=debug" >> /usr/local/etc/php/conf.d/xdebug.ini \
    && echo "xdebug.start_with_request=yes" >> /usr/local/etc/php/conf.d/xdebug.ini \
    && echo "xdebug.client_host=host.docker.internal" >> /usr/local/etc/php/conf.d/xdebug.ini \
    && echo "xdebug.client_port=9003" >> /usr/local/etc/php/conf.d/xdebug.ini

# Configure Apache
RUN a2enmod rewrite headers ssl \
    && sed -i 's/ServerTokens OS/ServerTokens Prod/' /etc/apache2/conf-available/security.conf \
    && sed -i 's/ServerSignature On/ServerSignature Off/' /etc/apache2/conf-available/security.conf
    
# Enable directory listing for /var/www/html
RUN echo "<Directory /var/www/html>\n\
    Options Indexes FollowSymLinks\n\
    AllowOverride All\n\
    Require all granted\n\
</Directory>" > /etc/apache2/conf-available/autoindex.conf \
    && a2enconf autoindex


# Create non-root user with home directory
RUN useradd -r -u 1000 -g www-data -m -d /home/webuser webuser


# Install sudo and allow webuser to run chown without password
RUN apt-get update \
    && apt-get install -y --no-install-recommends sudo \
    && echo "webuser ALL=(ALL) NOPASSWD: /bin/chown, /bin/chmod, /usr/sbin/apachectl" > /etc/sudoers.d/webuser \
    && chmod 440 /etc/sudoers.d/webuser \
    && rm -rf /var/lib/apt/lists/*




# Create PHP log directory and set permissions
RUN mkdir -p /var/log/php \
    && chown -R webuser:www-data /var/log/php \
    && chmod 755 /var/log/php

# Keep /var/www/html owned by webuser for image default
RUN chown -R webuser:www-data /var/www/html \
    && chmod -R 775 /var/www/html

# Switch to non-root user
USER webuser

# Health check
HEALTHCHECK --interval=30s --timeout=3s --retries=3 \
    CMD curl -f http://localhost/ || exit 1

    
