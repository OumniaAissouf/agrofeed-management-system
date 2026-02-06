# Utilisez une image PHP officielle comme base
FROM php:8.0-cli

# Installer Composer (gestionnaire de dépendances PHP)
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Copier les fichiers de votre projet dans l'image
COPY . /var/www/html

# Se rendre dans le répertoire du projet
WORKDIR /var/www/html

# Exécuter composer install pour installer les dépendances
RUN composer install --no-dev --no-interaction --prefer-dist --no-scripts

# Exposer le port 80
EXPOSE 80
