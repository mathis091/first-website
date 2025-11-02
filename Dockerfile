FROM php:8.2-apache

# Définir l'encodage UTF-8
ENV LANG=C.UTF-8 \
    LC_ALL=C.UTF-8

# Installer les extensions nécessaires
RUN docker-php-ext-install pdo pdo_mysql

# Activer les modules Apache
RUN a2enmod rewrite

# Configurer Apache pour UTF-8
RUN echo 'AddDefaultCharset utf-8' >> /etc/apache2/conf-enabled/charset.conf

# Copier le projet dans le conteneur
COPY . /var/www/html/

# Définir les permissions
RUN chown -R www-data:www-data /var/www/html

WORKDIR /var/www/html

EXPOSE 80

CMD ["apache2-foreground"]
