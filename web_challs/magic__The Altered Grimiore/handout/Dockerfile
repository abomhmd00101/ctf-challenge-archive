FROM php:8.2-apache

RUN a2enmod rewrite \
    && sed -i 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf

COPY .htaccess 404.php admin.php index.php lib.php login.php logout.php old.php profile.php update_role.php welcome.php /var/www/html/
COPY thjslfgblkf /var/www/html/thjslfgblkf

RUN chown -R www-data:www-data /var/www/html/thjslfgblkf

EXPOSE 80
