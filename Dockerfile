FROM php:8.2-apache

RUN apt-get update && apt-get install -y \
    libpq-dev \
    libicu-dev \
    zip unzip \
    && docker-php-ext-install intl pdo_pgsql pgsql


RUN a2enmod rewrite

ENV APACHE_DOCUMENT_ROOT /var/www/html/public

RUN sed -i 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/000-default.conf && \
    sed -i 's!/var/www/!/var/www/html/public!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

RUN echo '<Directory "/var/www/html/public">\n\
    AllowOverride All\n\
    Require all granted\n\
</Directory>' > /etc/apache2/conf-available/public-permission.conf && \
    a2enconf public-permission

RUN echo "ServerName localhost" >> /etc/apache2/apache2.conf

# copy folder 'app' (CodeIgniter) ke dalam container
COPY ./app /var/www/html
