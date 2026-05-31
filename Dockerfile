FROM php:8.2-apache

# Instalar extensión mysgli
RUN docker-php-ext-install mysqli

# Habilitar mod rewrite (opcional)
RUN a2enmod rewrite