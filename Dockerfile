# Utilise PHP 8.5 avec Apache pour servir l'application Symfony.
FROM php:8.5-apache

# Installe le pilote MySQL et le support de l'internationalisation.
# libicu-dev permet de compiler intl, et unzip aide Composer à extraire les archives.
# Installe les dépendances nécessaires à Composer, intl et au TLS de MongoDB.
RUN apt-get update \
    && apt-get install -y --no-install-recommends libicu-dev unzip libssl-dev pkg-config \
    && docker-php-ext-install pdo_mysql intl \
    && rm -rf /var/lib/apt/lists/*

# Installe et active le pilote PHP utilisé pour accéder à MongoDB Atlas.
RUN pecl install mongodb-2.5.0 \
    && docker-php-ext-enable mongodb

# Ajoute Composer pour installer les dépendances PHP du projet.
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

# Sert les fichiers depuis public/ et confie les routes Symfony à index.php.
RUN sed -i \
    's|DocumentRoot /var/www/html|DocumentRoot /var/www/html/public|' \
    /etc/apache2/sites-available/000-default.conf \
    && sed -i \
    '/DocumentRoot \/var\/www\/html\/public/a\    FallbackResource /index.php' \
    /etc/apache2/sites-available/000-default.conf

# Place les commandes exécutées dans le conteneur à la racine du projet.
WORKDIR /var/www/html