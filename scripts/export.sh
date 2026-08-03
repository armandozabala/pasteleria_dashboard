#!/bin/bash

# Script para generar el ZIP exportable del proyecto
# Uso: ./scripts/export.sh

# Ir a la raíz del proyecto
cd "$(dirname "$0")/.."

PROJECT_DIR=$(pwd)
PROJECT_NAME=$(basename "$PROJECT_DIR")
ZIP_NAME="${PROJECT_NAME}.zip"
ZIP_PATH="${PROJECT_DIR}/${ZIP_NAME}"

echo "📦 Generando ${ZIP_NAME}..."

# Eliminar ZIP anterior si existe
[ -f "$ZIP_PATH" ] && rm "$ZIP_PATH"

zip -r "$ZIP_PATH" . \
  --exclude ".git/*" \
  --exclude "node_modules/*" \
  --exclude "storage/logs/*.log" \
  --exclude "storage/framework/cache/data/*" \
  --exclude "storage/framework/sessions/[a-zA-Z0-9]*" \
  --exclude "storage/framework/views/*.php" \
  --exclude "*.zip" \
  2>/dev/null

SIZE=$(du -sh "$ZIP_PATH" | cut -f1)
echo "✅ Listo: ${ZIP_PATH} (${SIZE})"
