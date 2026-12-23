FROM php:8.3-apache

RUN docker-php-ext-install mysqli \
    && printf "upload_max_filesize=10M\npost_max_size=32M\n" > /usr/local/etc/php/conf.d/uploads.ini

COPY men-area/ /var/www/html/
COPY docker/init-db.php /usr/local/bin/init-db.php
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh

RUN chmod +x /usr/local/bin/entrypoint.sh \
    && mkdir -p /var/www/html/uploads \
    && chown -R www-data:www-data /var/www/html/uploads

EXPOSE 80

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
