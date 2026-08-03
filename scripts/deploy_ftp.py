#!/usr/bin/env python3
"""
Deploy Laravel app to shared hosting via FTPS.
Usage: python3 scripts/deploy_ftp.py
"""

import ftplib
import os
import sys
import ssl

# ── Configuración FTP ──────────────────────────────────────────────
FTP_HOST     = "ftp.armandozabala.dev"
FTP_PORT     = 21
FTP_USER     = "qneiynco@pasteleria.armandozabala.dev"
FTP_PASS     = "Arm.Dri2704"
FTP_ROOT     = "/"          # raíz del usuario FTP (ya apunta al directorio del sitio)

# ── Raíz local del proyecto ────────────────────────────────────────
LOCAL_ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))

# ── Directorios/archivos a excluir del upload ──────────────────────
EXCLUDE = {
    ".git", "node_modules", "tests", "Test",
    ".env",                          # se sube manualmente / por separado
    "pasteleria-laravel.zip",
    "pasteleriabur.sql",
    "deploy_ftp.py",
    ".DS_Store", "Thumbs.db",
}

# Subdirectorios de storage que no queremos subir (sólo creamos la carpeta vacía)
STORAGE_SKIP_CONTENT = {
    os.path.join("storage", "logs"),
    os.path.join("storage", "framework", "cache"),
    os.path.join("storage", "framework", "sessions"),
    os.path.join("storage", "framework", "views"),
}

# ── Archivos raíz para que Apache/cPanel sirva el app desde public/ ─
ROOT_INDEX = """\
<?php
// Redirige todas las peticiones al front controller de Laravel
define('LARAVEL_START', microtime(true));
require __DIR__.'/vendor/autoload.php';
$_SERVER['SCRIPT_FILENAME'] = __DIR__.'/public/index.php';
require __DIR__.'/public/index.php';
"""

ROOT_HTACCESS = """\
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteCond %{REQUEST_URI} !^/public/
    RewriteRule ^(.*)$ /public/$1 [L]
</IfModule>
"""

ENV_PRODUCTION = """\
APP_NAME=Pasteleria
APP_ENV=production
APP_KEY=base64:3zHfvSVkIblvCnbEV6N6MCEUVNwCNNpQcmP6qztYibA=
APP_DEBUG=false
APP_URL=https://pasteleria.armandozabala.dev

LOG_CHANNEL=stack
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=error

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=qneiynco_pasteleria
DB_USERNAME=qneiynco_administrador
DB_PASSWORD=$DriArm2704$

BROADCAST_DRIVER=log
CACHE_DRIVER=file
FILESYSTEM_DRIVER=local
QUEUE_CONNECTION=sync
SESSION_DRIVER=file
SESSION_LIFETIME=120

FTP_HOST=ftp.armandozabala.dev
FTP_USERNAME=qneiynco@pasteleria.armandozabala.dev
FTP_PASSWORD=Arm.Dri2704
FTP_PORT=21
FTP_ROOT=/pasteleria.armandozabala.dev
"""


def make_ftp():
    ctx = ssl.create_default_context()
    ctx.check_hostname = False
    ctx.verify_mode = ssl.CERT_NONE
    ftp = ftplib.FTP_TLS(context=ctx)
    ftp.connect(FTP_HOST, FTP_PORT, timeout=30)
    ftp.auth()
    ftp.login(FTP_USER, FTP_PASS)
    ftp.prot_p()
    ftp.set_pasv(True)
    print(f"✓ Conectado a {FTP_HOST}")
    return ftp


def ftp_mkdirs(ftp, remote_path):
    """Crea directorios remotos recursivamente si no existen."""
    parts = [p for p in remote_path.split("/") if p]
    current = ""
    for part in parts:
        current += "/" + part
        try:
            ftp.mkd(current)
            print(f"  + dir  {current}")
        except ftplib.error_perm:
            pass  # ya existe


def should_skip(rel_path):
    parts = rel_path.replace("\\", "/").split("/")
    for part in parts:
        if part in EXCLUDE:
            return True
    # saltar contenido de directorios de cache/logs pero no la carpeta misma
    norm = os.path.normpath(rel_path)
    for skip_dir in STORAGE_SKIP_CONTENT:
        if norm.startswith(skip_dir + os.sep) or norm == skip_dir:
            # sólo saltamos el *contenido*, no la carpeta en sí
            return norm != skip_dir and norm.startswith(skip_dir + os.sep)
    return False


def upload_file(ftp, local_path, remote_path):
    ftp_mkdirs(ftp, os.path.dirname(remote_path))
    with open(local_path, "rb") as f:
        try:
            ftp.storbinary(f"STOR {remote_path}", f)
            print(f"  ↑ {remote_path}")
        except ftplib.all_errors as e:
            print(f"  ✗ ERROR {remote_path}: {e}", file=sys.stderr)


def upload_string(ftp, content, remote_path):
    import io
    ftp_mkdirs(ftp, os.path.dirname(remote_path))
    ftp.storbinary(f"STOR {remote_path}", io.BytesIO(content.encode()))
    print(f"  ↑ {remote_path}  (generado)")


def deploy():
    ftp = make_ftp()

    # ── Subir index.php, .htaccess y .env de producción ───────────
    print("\n── Archivos raíz ──")
    upload_string(ftp, ROOT_INDEX,      "/index.php")
    upload_string(ftp, ROOT_HTACCESS,   "/.htaccess")
    upload_string(ftp, ENV_PRODUCTION,  "/.env")

    # ── Crear directorios de storage vacíos ───────────────────────
    print("\n── Directorios storage ──")
    for d in STORAGE_SKIP_CONTENT:
        ftp_mkdirs(ftp, "/" + d.replace("\\", "/"))

    # ── Subir todos los archivos del proyecto ─────────────────────
    print("\n── Subiendo archivos ──")
    total = 0
    for dirpath, dirnames, filenames in os.walk(LOCAL_ROOT):
        # Filtrar directorios excluidos in-place para que os.walk no entre en ellos
        dirnames[:] = [
            d for d in dirnames
            if d not in EXCLUDE and not should_skip(
                os.path.relpath(os.path.join(dirpath, d), LOCAL_ROOT)
            )
        ]

        for filename in filenames:
            local_abs  = os.path.join(dirpath, filename)
            rel        = os.path.relpath(local_abs, LOCAL_ROOT)

            if should_skip(rel):
                continue

            remote = "/" + rel.replace("\\", "/")
            upload_file(ftp, local_abs, remote)
            total += 1

    print(f"\n✓ Despliegue completo — {total} archivos subidos.")
    ftp.quit()


if __name__ == "__main__":
    deploy()
