FROM php:8.1-cli

# Instalar dependências do sistema
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libzip-dev \
    libonig-dev \
    libxml2-dev \
    && docker-php-ext-install pdo_mysql zip mbstring xml

# Instalar Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Copiar arquivos e instalar dependências
COPY . /var/www/html
RUN composer install --no-dev --optimize-autoloader --no-interaction

# Gerar APP_KEY se não existir em runtime (Render definirá APP_KEY via env)
RUN php -r "if(!file_exists('.env')){ copy('.env.example','.env'); }"

EXPOSE 10000

ENV PORT=10000

CMD ["php","artisan","serve","--host=0.0.0.0","--port=10000"]
