# رفع نسخة PHP إلى 8.3 لتتوافق مع مكتبات Symfony و lcobucci
FROM php:8.3-apache

# تثبيت الأدوات الأساسية والمكتبات اللازمة لـ PostgreSQL
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libpq-dev \
    zip \
    unzip \
    git \
    && docker-php-ext-install pdo_pgsql pgsql pdo_mysql

# تثبيت Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# تفعيل مود الروابط
RUN a2enmod rewrite

# ضبط المجلد والملفات
COPY . /var/www/html
WORKDIR /var/www/html

# تثبيت المكتبات
RUN composer install --no-dev --optimize-autoloader --ignore-platform-reqs

# منح الصلاحيات
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

ENV APACHE_DOCUMENT_ROOT /var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf

EXPOSE 80
