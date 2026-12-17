#!/bin/bash

# ==============================================================================
# Script de exportación y sincronización de BD local -> Servidor
# ==============================================================================
# Uso:
#   1) Solo exportar dump completo + dump de recursos (ideal para phpMyAdmin/cPanel):
#        ./scripts/sync_db_to_server.sh
#
#   2) Exportar y sincronizar automáticamente por SSH al servidor:
#        REMOTE_SSH="usuario@tu-servidor.com" \
#        REMOTE_DB_NAME="nombre_bd_remota" \
#        REMOTE_DB_USER="usuario_bd_remota" \
#        REMOTE_DB_PASS="clave_bd_remota" \
#        ./scripts/sync_db_to_server.sh --push
#
# Variables locales opcionales (por defecto lee .env / XAMPP):
#   LOCAL_DB_NAME (default: pasteleriabur)
#   LOCAL_DB_USER (default: root)
#   LOCAL_DB_PASS (default: vacío)
# ==============================================================================

set -euo pipefail

cd "$(dirname "$0")/.."

# Cargar variables opcionales desde .env si existe
if [ -f ".env" ]; then
    while IFS='=' read -r key value; do
        [[ -z "$key" || "$key" =~ ^# ]] && continue
        key="$(echo "$key" | xargs)"
        value="$(echo "$value" | sed -e 's/^"//' -e 's/"$//' -e "s/^'//" -e "s/'$//")"
        case "$key" in
            REMOTE_SSH|REMOTE_DB_NAME|REMOTE_DB_USER|REMOTE_DB_PASS|LOCAL_DB_NAME|LOCAL_DB_USER|LOCAL_DB_PASS)
                export "${key}=${!key:-$value}"
                ;;
        esac
    done < .env
fi

# Detectar mysqldump (XAMPP o sistema)
if [ -x "/Applications/XAMPP/xamppfiles/bin/mysqldump" ]; then
    MYSQLDUMP="/Applications/XAMPP/xamppfiles/bin/mysqldump"
elif command -v mysqldump >/dev/null 2>&1; then
    MYSQLDUMP="$(command -v mysqldump)"
else
    echo "❌ No se encontró mysqldump. Instala MySQL o verifica XAMPP."
    exit 1
fi

LOCAL_DB_NAME="${LOCAL_DB_NAME:-pasteleriabur}"
LOCAL_DB_USER="${LOCAL_DB_USER:-root}"
LOCAL_DB_PASS="${LOCAL_DB_PASS:-}"

TIMESTAMP="$(date +%Y%m%d_%H%M%S)"
OUT_DIR="database/sync"
FULL_DUMP="${OUT_DIR}/pasteleriabur_full_${TIMESTAMP}.sql"
LATEST_DUMP="${OUT_DIR}/pasteleriabur_latest.sql"
RECURSOS_DUMP="${OUT_DIR}/recursos_latest.sql"

mkdir -p "$OUT_DIR"

AUTH_ARGS=("-u" "$LOCAL_DB_USER")
if [ -n "$LOCAL_DB_PASS" ]; then
    AUTH_ARGS+=("-p${LOCAL_DB_PASS}")
fi

echo "📦 Exportando base de datos local '${LOCAL_DB_NAME}'..."
"$MYSQLDUMP" "${AUTH_ARGS[@]}" \
    --single-transaction \
    --triggers \
    --add-drop-table \
    --default-character-set=utf8mb4 \
    "$LOCAL_DB_NAME" > "$FULL_DUMP"

cp "$FULL_DUMP" "$LATEST_DUMP"

echo "📦 Exportando dump específico de Recursos (ingredientes + materiales)..."
"$MYSQLDUMP" "${AUTH_ARGS[@]}" \
    --single-transaction \
    --add-drop-table \
    --default-character-set=utf8mb4 \
    "$LOCAL_DB_NAME" ingredientes materiales > "$RECURSOS_DUMP"

FULL_SIZE="$(du -sh "$LATEST_DUMP" | cut -f1)"
REC_SIZE="$(du -sh "$RECURSOS_DUMP" | cut -f1)"

echo "✅ Dump completo listo:  ${LATEST_DUMP} (${FULL_SIZE})"
echo "✅ Dump de recursos:     ${RECURSOS_DUMP} (${REC_SIZE})"

if [ "${1:-}" = "--push" ]; then
    if [ -z "${REMOTE_SSH:-}" ] || [ -z "${REMOTE_DB_NAME:-}" ] || [ -z "${REMOTE_DB_USER:-}" ]; then
        echo ""
        echo "❌ Para usar --push debes definir: REMOTE_SSH, REMOTE_DB_NAME, REMOTE_DB_USER (y REMOTE_DB_PASS si aplica)."
        exit 1
    fi

    REMOTE_TMP="/tmp/pasteleriabur_sync_${TIMESTAMP}.sql"
    REMOTE_BACKUP="/tmp/pasteleriabur_backup_${TIMESTAMP}.sql"
    REMOTE_PASS_ARG=""
    if [ -n "${REMOTE_DB_PASS:-}" ]; then
        REMOTE_PASS_ARG="-p'${REMOTE_DB_PASS}'"
    fi

    echo ""
    echo "🛡️  Creando respaldo previo en el servidor (${REMOTE_SSH})..."
    ssh "$REMOTE_SSH" "mysqldump -u '${REMOTE_DB_USER}' ${REMOTE_PASS_ARG} --single-transaction '${REMOTE_DB_NAME}' > '${REMOTE_BACKUP}'"
    echo "✅ Respaldo remoto guardado en: ${REMOTE_BACKUP}"

    echo "🚀 Subiendo dump al servidor..."
    scp "$LATEST_DUMP" "${REMOTE_SSH}:${REMOTE_TMP}"

    echo "🔄 Importando en la base de datos remota '${REMOTE_DB_NAME}'..."
    ssh "$REMOTE_SSH" "mysql -u '${REMOTE_DB_USER}' ${REMOTE_PASS_ARG} --default-character-set=utf8mb4 '${REMOTE_DB_NAME}' < '${REMOTE_TMP}' && rm -f '${REMOTE_TMP}'"

    echo ""
    echo "🎉 Sincronización completada con éxito."
else
    echo ""
    echo "ℹ️  Para subirlo a cPanel / phpMyAdmin:"
    echo "    - Importa '${LATEST_DUMP}' (BD completa) o '${RECURSOS_DUMP}' (solo Recursos)."
    echo "ℹ️  Para sincronizar automáticamente por SSH, ejecuta con --push (ver cabecera del script)."
fi
