FROM php:8.2-apache

WORKDIR /var/www/html

COPY src/ /var/www/html/
COPY etc/passwd /var/www/etc/passwd

RUN chown -R www-data:www-data /var/www/html /var/www/etc \
    && find /var/www/html -type d -exec chmod 755 {} \; \
    && find /var/www/html -type f -exec chmod 644 {} \; \
    && chmod 644 /var/www/etc/passwd

EXPOSE 80
