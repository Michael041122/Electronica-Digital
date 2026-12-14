#!/bin/sh
set -e

echo "Iniciando preparación para producción de Electrónica Digital MX..."

# Crear .env desde .env.example si no existe (necesario para key:generate)
if [ ! -f /var/www/html/.env ]; then
    cp /var/www/html/.env.example /var/www/html/.env
    echo "Archivo .env creado desde .env.example"
fi

# Generar APP_KEY si no existe (crítico para que Laravel arranque)
php artisan key:generate --force

# Solo crear SQLite si DB_CONNECTION es sqlite
if [ "${DB_CONNECTION:-mysql}" = "sqlite" ]; then
    DB_FILE="${DB_DATABASE:-/var/www/html/database/database.sqlite}"
    if [ ! -f "$DB_FILE" ]; then
        mkdir -p "$(dirname "$DB_FILE")"
        touch "$DB_FILE"
        echo "Base SQLite creada en $DB_FILE."
    fi
fi

# Crear directorios de almacenamiento y enlace public/storage
mkdir -p /var/www/html/storage/app/public /var/www/html/storage/framework/cache /var/www/html/storage/framework/sessions /var/www/html/storage/framework/views /var/www/html/storage/logs
php artisan storage:link --force || true

# Limpiar cachés previos por si acaso
php artisan config:clear || true
php artisan route:clear || true
php artisan view:clear || true

# Ejecutar migraciones y seeders idempotentes
php artisan migrate --force
php artisan db:seed --force

# Optimización de caché para producción
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "Sistema optimizado y listo en puerto ${PORT:-8000}."

exec php artisan serve --host=0.0.0.0 --port="${PORT:-8000}"
