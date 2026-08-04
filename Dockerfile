# Usa a imagem oficial do PHP com Apache
FROM php:8.2-apache

# Instala extensões necessárias para o Laravel e PostgreSQL
RUN apt-get update && apt-get install -y \
    libpq-dev \
    libzip-dev \
    zip \
    unzip \
    && docker-php-ext-install pdo_pgsql pgsql zip

# Instala o Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Habilita o mod_rewrite do Apache
RUN a2enmod rewrite

# Define o diretório de trabalho
WORKDIR /var/www/html

# Copia os arquivos do projeto (exclui .env, node_modules, etc. via .dockerignore)
COPY . .

# Instala as dependências do Composer (sem dev, otimizado)
RUN composer install --no-interaction --optimize-autoloader --no-dev

# Cria o link simbólico para storage (resolve o problema das imagens)
# --force evita que o comando pergunte se já existe
RUN rm -rf public/storage && ln -s /var/www/html/storage/app/public public/storage

# Ajusta permissões das pastas que o Laravel precisa escrever
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# Configura o DocumentRoot do Apache para apontar para /public
ENV APACHE_DOCUMENT_ROOT /var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# Expõe a porta 80 (padrão do Apache)
EXPOSE 80