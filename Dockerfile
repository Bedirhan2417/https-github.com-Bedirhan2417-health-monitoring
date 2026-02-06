FROM php:8.1-apache

# MySQL uzantılarını kur
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Apache mod_rewrite etkinleştir
RUN a2enmod rewrite

# Apache ayarlarını güncelle - AllowOverride All
RUN sed -i 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf

# Çalışma dizini
WORKDIR /var/www/html

# Proje dosyalarını kopyala
COPY . /var/www/html/

# Dosya izinleri
RUN chown -R www-data:www-data /var/www/html

# Railway PORT ortam değişkenini kullan
RUN sed -i 's/80/${PORT}/g' /etc/apache2/sites-available/000-default.conf /etc/apache2/ports.conf

# Apache'yi arka planda çalıştır
CMD ["apache2-foreground"]
