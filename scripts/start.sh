#!/bin/sh
set -e
php scripts/migrate.php
php scripts/seed.php || true
exec php -S 0.0.0.0:${PORT:-10000} -t public
