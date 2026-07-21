FROM php:7.4-fpm-bullseye

# 系统依赖（不含nginx，Nginx部署在容器外部）
RUN apt-get update && apt-get install -y --no-install-recommends \
    curl \
    supervisor \
    nodejs \
    npm \
    default-mysql-client \
    libfreetype6-dev \
    libjpeg62-turbo-dev \
    libpng-dev \
    libzip-dev \
    libcurl4-openssl-dev \
    libonig-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
        pdo_mysql \
        mysqli \
        gd \
        curl \
        mbstring \
        zip \
        bcmath \
        opcache \
    && rm -rf /var/lib/apt/lists/*

# PHP配置
RUN echo "memory_limit = 256M" > /usr/local/etc/php/conf.d/custom.ini \
    && echo "upload_max_filesize = 50M" >> /usr/local/etc/php/conf.d/custom.ini \
    && echo "post_max_size = 50M" >> /usr/local/etc/php/conf.d/custom.ini \
    && echo "max_execution_time = 300" >> /usr/local/etc/php/conf.d/custom.ini \
    && echo "date.timezone = Asia/Shanghai" >> /usr/local/etc/php/conf.d/custom.ini

WORKDIR /app

# 复制应用代码
COPY . /app

# 删除.user.ini避免open_basedir限制
RUN rm -f /app/public/.user.ini

# 创建runtime目录
RUN mkdir -p /app/runtime/cache /app/runtime/log /app/runtime/sess /app/runtime/temp \
    && chmod -R 777 /app/runtime \
    && chown -R www-data:www-data /app

# 安装Node.js依赖
RUN cd /app/nodejs && npm install --omit=dev 2>/dev/null || true

# PHP-FPM配置 - 监听所有接口（外部Nginx连接用）
RUN echo '[www]' > /usr/local/etc/php-fpm.d/zz-custom.conf \
    && echo 'listen = 0.0.0.0:9000' >> /usr/local/etc/php-fpm.d/zz-custom.conf \
    && echo 'pm = dynamic' >> /usr/local/etc/php-fpm.d/zz-custom.conf \
    && echo 'pm.max_children = 10' >> /usr/local/etc/php-fpm.d/zz-custom.conf \
    && echo 'pm.start_servers = 2' >> /usr/local/etc/php-fpm.d/zz-custom.conf \
    && echo 'pm.min_spare_servers = 1' >> /usr/local/etc/php-fpm.d/zz-custom.conf \
    && echo 'pm.max_spare_servers = 5' >> /usr/local/etc/php-fpm.d/zz-custom.conf \
    && echo 'request_terminate_timeout = 300' >> /usr/local/etc/php-fpm.d/zz-custom.conf

# Supervisor配置
COPY deploy/supervisord-app.conf /etc/supervisor/conf.d/app.conf

EXPOSE 9000

HEALTHCHECK --interval=30s --timeout=5s --start-period=60s --retries=3 \
    CMD php /app/public/health.php || exit 1

CMD ["supervisord", "-n", "-c", "/etc/supervisor/supervisord.conf"]
