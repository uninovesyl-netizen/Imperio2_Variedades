FROM php:8.2-apache

# Instala extensões MySQL (mysqli e pdo_mysql) e ativa mod_rewrite
RUN apt-get update && apt-get install -y \
    default-mysql-client \
    && docker-php-ext-install mysqli pdo pdo_mysql \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

# Copia os arquivos do projeto para a pasta pública do Apache
COPY . /var/www/html/

# Ajusta permissões de escrita
RUN chown -R www-data:www-data /var/www/html

EXPOSE 80