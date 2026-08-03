#!/bin/bash

# Script para ejecutar migraciones de Laravel
# Uso: ./scripts/migrate.sh

cd "$(dirname "$0")/.."

echo "🚀 Ejecutando migraciones..."
php artisan migrate --force

echo "✅ Migraciones completadas"
