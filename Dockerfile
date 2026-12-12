
FROM php:8.4-apache

ENV DEBIAN_FRONTEND=noninteractive

# Install MariaDB, Supervisor, dan ekstensi PHP
RUN apt-get update && apt-get install -y --no-install-recommends \
    mariadb-server \
    supervisor \
    libonig-dev \
    && docker-php-ext-install pdo_mysql mbstring \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

# Direktori website Apache
WORKDIR /var/www/html

# Salin seluruh file website
COPY public/ /var/www/html/

# Salin file konfigurasi database dan proses container
COPY docker/init.sql /docker/init.sql
COPY docker/start-container.sh /usr/local/bin/start-container.sh
COPY docker/supervisord.conf /etc/supervisor/supervisord.conf

# Atur izin dan direktori MariaDB
RUN chmod +x /usr/local/bin/start-container.sh \
    && mkdir -p /run/mysqld \
    && chown mysql:mysql /run/mysqld \
    && chown -R www-data:www-data /var/www/html

# Port website
EXPOSE 80

# Jalankan seluruh layanan
CMD ["/usr/local/bin/start-container.sh"]
