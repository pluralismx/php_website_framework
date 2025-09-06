FROM php:8.2-apache

# Instala extensiones necesarias
RUN docker-php-ext-install pdo pdo_mysql

# Copia configuración personalizada si la necesitas
COPY docker/php.ini /usr/local/etc/php/

# Habilita .htaccess y mod_rewrite
RUN a2enmod rewrite

# Configura el documento raíz
ENV APACHE_DOCUMENT_ROOT /var/www/html/public

# Cambia la raíz en apache
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/000-default.conf

WORKDIR /var/www/html
