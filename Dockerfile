FROM php:5.6-apache

RUN a2enmod rewrite

RUN sed -i 's#DocumentRoot /var/www/html#DocumentRoot /var/www/html/app/webroot#' /etc/apache2/sites-available/000-default.conf

WORKDIR /var/www/html
COPY . /var/www/html

RUN mkdir -p app/tmp/cache/persistent app/tmp/cache/models app/tmp/cache/views app/tmp/logs app/tmp/sessions app/tmp/tests \
	&& chown -R www-data:www-data app/tmp app/Plugin/Webzash/Database app/Config \
	&& chmod -R 775 app/tmp app/Plugin/Webzash/Database
