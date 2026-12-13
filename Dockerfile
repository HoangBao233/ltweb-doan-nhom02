FROM php:8.4-apache

# 1. Cài đặt gói hệ thống và các PHP extensions cần cho Laravel 12
RUN apt-get update && apt-get install -y --no-install-recommends \
    git \
    unzip \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    libzip-dev \
    libicu-dev \
    libonig-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" \
        pdo_mysql \
        mbstring \
        zip \
        exif \
        pcntl \
        bcmath \
        gd \
        intl \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# 2. Cấu hình PHP (hỗ trợ tải tài liệu tối đa 10MB+, múi giờ Việt Nam, ẩn phiên bản PHP)
RUN printf "upload_max_filesize = 16M\npost_max_size = 20M\nmemory_limit = 256M\ndate.timezone = Asia/Ho_Chi_Minh\nexpose_php = Off\n" \
    > /usr/local/etc/php/conf.d/classquiz.ini

# 3. Bật Apache mod_rewrite, trỏ DocumentRoot vào thư mục public/ và ẩn chữ ký máy chủ
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN a2enmod rewrite headers \
    && sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf \
    && printf "\nServerTokens Prod\nServerSignature Off\n" >> /etc/apache2/apache2.conf

# 4. Nạp Composer chính thức
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# 5. Cài thư viện PHP từ composer.lock trước để tận dụng Docker layer cache
COPY composer.json composer.lock ./
RUN composer install \
    --no-dev \
    --no-interaction \
    --prefer-dist \
    --optimize-autoloader \
    --no-scripts

# 6. Sao chép mã nguồn dự án
COPY . /var/www/html

RUN composer dump-autoload --optimize --no-dev \
    && mkdir -p \
        storage/app/private \
        storage/app/public \
        storage/framework/cache/data \
        storage/framework/sessions \
        storage/framework/views \
        storage/logs \
        bootstrap/cache \
        public/uploads/avatars \
        logs \
    && chown -R www-data:www-data storage bootstrap/cache public/uploads logs

# 7. Gắn script khởi động tự tạo APP_KEY, chờ MySQL và chạy migrate + seed lần đầu
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN sed -i 's/\r$//' /usr/local/bin/entrypoint.sh \
    && chmod +x /usr/local/bin/entrypoint.sh

EXPOSE 80

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
CMD ["apache2-foreground"]

