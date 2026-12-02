#!/bin/sh
set -e

# The app volume (.:/app) shadows the image contents, so the Composer
# autoloader must exist on the host. Generate it on first boot.
if [ ! -f /app/vendor/autoload.php ]; then
    echo "vendor/ missing — running composer install..."
    composer install --working-dir=/app --no-interaction --no-progress
fi

exec docker-php-entrypoint "$@"
