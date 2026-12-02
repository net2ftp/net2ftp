# net2ftp — web-based FTP, SFTP/SSH and Amazon S3 client
#
#   docker compose up -d                      (with MariaDB, see compose.yaml)
#   docker run -d -p 8080:80 -v net2ftp-storage:/var/www/net2ftp/storage net2ftp/net2ftp   (without database)
#
# Settings come from N2F_* environment variables (see docker/config.php and README.md → Docker).
FROM php:8.4-apache

# PHP extensions net2ftp uses: ftp (with FTPS), zip, pdo_mysql (logs), gmp (fast SSH keys), bz2 (tar.bz2).
# curl, mbstring, openssl, sodium, fileinfo, phar and zlib are part of the official image.
# The build libraries are removed afterwards; the runtime libraries the extensions link to are kept.
RUN set -eux; \
    savedAptMark="$(apt-mark showmanual)"; \
    apt-get update; \
    apt-get install -y --no-install-recommends libzip-dev libgmp-dev libbz2-dev libssl-dev; \
    docker-php-ext-configure ftp --with-ftp-ssl; \
    docker-php-ext-install -j"$(nproc)" ftp zip pdo_mysql gmp bz2; \
    apt-mark auto '.*' > /dev/null; \
    apt-mark manual $savedAptMark > /dev/null; \
    find /usr/local -type f -name '*.so' -exec ldd '{}' ';' \
      | awk '/=>/ { so = $(NF-1); if (index(so, "/usr/local/") == 1) next; gsub("^/(usr/)?", "", so); printf "*%s\n", so }' \
      | sort -u | xargs -r dpkg-query --search | cut -d: -f1 | sort -u | xargs -r apt-mark manual; \
    apt-get purge -y --auto-remove -o APT::AutoRemove::RecommendsImportant=false; \
    rm -rf /var/lib/apt/lists/*; \
    php -r 'foreach (["ftp","zip","pdo_mysql","gmp","bz2","openssl","curl","sodium"] as $e) if (!extension_loaded($e)) { fwrite(STDERR, "missing $e\n"); exit(1); } if (!function_exists("ftp_ssl_connect")) { fwrite(STDERR, "ftp without SSL\n"); exit(1); }'; \
    a2enmod rewrite headers expires deflate; \
    echo 'ServerName localhost' > /etc/apache2/conf-enabled/servername.conf; \
    mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

COPY docker/php.ini "$PHP_INI_DIR/conf.d/zz-net2ftp.ini"
COPY docker/apache.conf /etc/apache2/sites-available/000-default.conf

WORKDIR /var/www/net2ftp
COPY --chown=www-data:www-data . /var/www/net2ftp
# the settings file reads the N2F_* environment variables; your own overrides go in /config/config.php
RUN set -eux; \
    cp docker/config.php config.php; \
    rm -rf tests tools .git* storage/tmp/*; \
    mkdir -p storage/tmp /config; \
    chown -R www-data:www-data storage; \
    chmod +x docker/entrypoint.sh

VOLUME ["/var/www/net2ftp/storage"]
EXPOSE 80
HEALTHCHECK --interval=60s --timeout=5s --start-period=30s CMD curl -fsS -o /dev/null http://127.0.0.1/api.php?action=session || exit 1

ENTRYPOINT ["/var/www/net2ftp/docker/entrypoint.sh"]
CMD ["apache2-foreground"]
