# Tag exact obligatoire : PHP >= 8.4.27 (failles PHP2Shell CVE-2026-109618/109619)
FROM php:8.4.27-fpm

# Garde : la construction échoue si l'image fournit un PHP sous le seuil
RUN php -r 'exit(version_compare(PHP_VERSION, "8.4.27", ">=") ? 0 : 1);'

# Réglages PHP de développement (erreurs affichées)
RUN cp "$PHP_INI_DIR/php.ini-development" "$PHP_INI_DIR/php.ini"

# Argument pour l'utilisateur
ARG UID=1000
ARG GID=1000

# Installer les dépendances système
RUN apt-get update && apt-get install -y \
    curl \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libonig-dev \
    libzip-dev \
    unzip \
    git \
    nano \
    libpq-dev \
    default-mysql-client \
    && docker-php-ext-install pdo_mysql mbstring zip exif pcntl gd \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Installer Composer
COPY --from=composer:2.11.3 /usr/bin/composer /usr/bin/composer

# Créer un utilisateur non-root correspondant à l'hôte
RUN groupadd -g $GID sail && \
    useradd -u $UID -g sail -m sail && \
    chown -R sail:sail /home/sail

# Changer l'utilisateur par défaut

# Définir le répertoire de travail
WORKDIR /var/www/html

# Copier les fichiers de l'application
COPY . .

# Configurer les permissions nécessaires
RUN chmod -R 775 /var/www/html/storage 
RUN chown -R sail:sail /var/www/html/storage
RUN chown -R sail:sail /var/www/html/bootstrap/cache
# Installer les dépendances PHP
RUN composer install --optimize-autoloader

# Exposer le port PHP-FPM
EXPOSE 9000

USER sail

CMD ["php-fpm"]
