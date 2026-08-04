#!/usr/bin/env python3
"""
Deploy limpio: borra el servidor, sube todo, corre migraciones.
Uso: python3 scripts/deploy_clean.py
"""
import ftplib, ssl, os, sys
import pymysql

# ── Config ──────────────────────────────────────────────────────────
FTP_HOST = "ftp.armandozabala.dev"
FTP_PORT = 21
FTP_USER = "qneiynco@pasteleria.armandozabala.dev"
FTP_PASS = "Arm.Dri2704"

DB_HOST = "213.109.149.141"
DB_PORT = 3306
DB_USER = "qneiynco_administrador"
DB_PASS = "$DriArm2704$"
DB_NAME = "qneiynco_pasteleria"

LOCAL_ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))

EXCLUDE = {
    ".git", "node_modules", "tests",
    "pasteleria-laravel.zip", "pasteleriabur.sql",
    ".DS_Store", "Thumbs.db",
}
SKIP_CONTENT_DIRS = {
    os.path.join("storage", "logs"),
    os.path.join("storage", "framework", "cache"),
    os.path.join("storage", "framework", "sessions"),
    os.path.join("storage", "framework", "views"),
}

ENV_PRODUCTION = """\
APP_NAME=Pasteleria
APP_ENV=production
APP_KEY=base64:3zHfvSVkIblvCnbEV6N6MCEUVNwCNNpQcmP6qztYibA=
APP_DEBUG=false
APP_URL=https://pasteleria.armandozabala.dev

LOG_CHANNEL=stack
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


# ── FTP helpers ──────────────────────────────────────────────────────
def make_ftp():
    ctx = ssl.create_default_context()
    ctx.check_hostname = False
    ctx.verify_mode = ssl.CERT_NONE
    ftp = ftplib.FTP_TLS(context=ctx)
    ftp.connect(FTP_HOST, FTP_PORT, timeout=60)
    ftp.auth(); ftp.login(FTP_USER, FTP_PASS); ftp.prot_p(); ftp.set_pasv(True)
    return ftp


def ftp_mkdirs(ftp, path):
    parts = [p for p in path.split("/") if p]
    cur = ""
    for p in parts:
        cur += "/" + p
        try: ftp.mkd(cur)
        except: pass


def ftp_delete_recursive(ftp, path):
    try:
        items = []
        ftp.dir(path, items.append)
        for item in items:
            parts = item.split()
            if not parts: continue
            name = parts[-1]
            if name in (".", ".."): continue
            full = f"{path}/{name}"
            if item.startswith("d"):
                ftp_delete_recursive(ftp, full)
            else:
                try:
                    ftp.delete(full)
                except: pass
        try: ftp.rmd(path)
        except: pass
    except: pass


def upload_file(ftp, local_path, remote_path):
    ftp_mkdirs(ftp, os.path.dirname(remote_path))
    with open(local_path, "rb") as f:
        ftp.storbinary(f"STOR {remote_path}", f)
    sys.stdout.write(f"↑ {remote_path}\n")
    sys.stdout.flush()


def upload_string(ftp, content, remote_path):
    import io
    ftp_mkdirs(ftp, os.path.dirname(remote_path))
    ftp.storbinary(f"STOR {remote_path}", io.BytesIO(content.encode()))
    print(f"↑ {remote_path}  (generado)")


def should_skip(rel_path):
    parts = rel_path.replace("\\", "/").split("/")
    for part in parts:
        if part in EXCLUDE: return True
    norm = os.path.normpath(rel_path)
    for sd in SKIP_CONTENT_DIRS:
        if norm.startswith(sd + os.sep):
            return True
    return False


# ── Paso 1: Borrar contenido del servidor ────────────────────────────
def step_delete(ftp):
    print("\n═══ PASO 1: Borrando contenido del servidor ═══")
    items = []
    ftp.dir("/", items.append)
    for item in items:
        parts = item.split()
        if not parts: continue
        name = parts[-1]
        if name in (".", "..", ".ftpquota"): continue
        full = f"/{name}"
        print(f"  ✗ {full}")
        if item.startswith("d"):
            ftp_delete_recursive(ftp, full)
        else:
            try: ftp.delete(full)
            except: pass
    print("✓ Servidor limpio")


# ── Paso 2: Subir todos los archivos ────────────────────────────────
def step_upload(ftp):
    print("\n═══ PASO 2: Subiendo archivos ═══")

    # Crear dirs de storage vacíos
    for sd in SKIP_CONTENT_DIRS:
        ftp_mkdirs(ftp, "/" + sd.replace("\\", "/"))

    # .env de producción
    upload_string(ftp, ENV_PRODUCTION, "/.env")

    total = 0
    for dirpath, dirnames, filenames in os.walk(LOCAL_ROOT):
        dirnames[:] = sorted([
            d for d in dirnames
            if d not in EXCLUDE and not should_skip(
                os.path.relpath(os.path.join(dirpath, d), LOCAL_ROOT)
            )
        ])
        for filename in sorted(filenames):
            local_abs = os.path.join(dirpath, filename)
            rel = os.path.relpath(local_abs, LOCAL_ROOT)
            if should_skip(rel) or rel == ".env": continue
            remote = "/" + rel.replace("\\", "/")
            upload_file(ftp, local_abs, remote)
            total += 1

    print(f"\n✓ Upload completo — {total} archivos")


# ── Paso 3: Migraciones por MySQL ────────────────────────────────────
def step_migrate():
    print("\n═══ PASO 3: Ejecutando migraciones ═══")
    conn = pymysql.connect(
        host=DB_HOST, port=DB_PORT,
        user=DB_USER, password=DB_PASS,
        database=DB_NAME, connect_timeout=10, autocommit=True
    )
    cur = conn.cursor()

    cur.execute("SELECT migration FROM migrations")
    done = {r[0] for r in cur.fetchall()}
    print(f"  Migraciones ya ejecutadas: {len(done)}")

    migrations_dir = os.path.join(LOCAL_ROOT, "database", "migrations")
    files = sorted(os.listdir(migrations_dir))

    for fname in files:
        name = fname.replace(".php", "")
        if name in done:
            print(f"  ✓ (ya existe) {name}")

    # Tablas que necesitamos crear si no existen
    pending_sql = []

    if "2026_08_02_000001_create_preparaciones_table" not in done:
        pending_sql.append(("preparaciones", """
            CREATE TABLE IF NOT EXISTS `preparaciones` (
                `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                `user_id` BIGINT UNSIGNED NOT NULL,
                `nombre` VARCHAR(255) NOT NULL,
                `descripcion` TEXT NULL,
                `rendimiento_cantidad` DECIMAL(10,2) NOT NULL DEFAULT 1,
                `rendimiento_unidad` VARCHAR(255) NOT NULL DEFAULT 'kg',
                `costo_total` DECIMAL(10,2) NOT NULL DEFAULT 0,
                `activo` TINYINT(1) NOT NULL DEFAULT 1,
                `created_at` TIMESTAMP NULL, `updated_at` TIMESTAMP NULL,
                INDEX `preparaciones_user_id_activo_index` (`user_id`, `activo`),
                CONSTRAINT `preparaciones_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        """))

    if "2026_08_02_000002_create_preparacion_ingrediente_table" not in done:
        pending_sql.append(("preparacion_ingrediente", """
            CREATE TABLE IF NOT EXISTS `preparacion_ingrediente` (
                `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                `preparacion_id` BIGINT UNSIGNED NOT NULL,
                `ingrediente_id` BIGINT UNSIGNED NOT NULL,
                `cantidad` DECIMAL(10,4) NOT NULL,
                `unidad` VARCHAR(255) NOT NULL,
                `costo` DECIMAL(10,2) NOT NULL DEFAULT 0,
                `created_at` TIMESTAMP NULL, `updated_at` TIMESTAMP NULL,
                CONSTRAINT `prep_ing_preparacion_fk` FOREIGN KEY (`preparacion_id`) REFERENCES `preparaciones`(`id`) ON DELETE CASCADE,
                CONSTRAINT `prep_ing_ingrediente_fk` FOREIGN KEY (`ingrediente_id`) REFERENCES `ingredientes`(`id`) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        """))

    if "2026_08_02_000003_create_receta_preparacion_table" not in done:
        pending_sql.append(("receta_preparacion", """
            CREATE TABLE IF NOT EXISTS `receta_preparacion` (
                `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                `receta_id` BIGINT UNSIGNED NOT NULL,
                `preparacion_id` BIGINT UNSIGNED NOT NULL,
                `cantidad` DECIMAL(10,4) NOT NULL,
                `unidad` VARCHAR(255) NOT NULL,
                `costo` DECIMAL(10,2) NOT NULL DEFAULT 0,
                `created_at` TIMESTAMP NULL, `updated_at` TIMESTAMP NULL,
                CONSTRAINT `receta_prep_receta_fk` FOREIGN KEY (`receta_id`) REFERENCES `recetas`(`id`) ON DELETE CASCADE,
                CONSTRAINT `receta_prep_preparacion_fk` FOREIGN KEY (`preparacion_id`) REFERENCES `preparaciones`(`id`) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        """))

    for name, sql in pending_sql:
        try:
            cur.execute(sql)
            cur.execute(
                "INSERT IGNORE INTO migrations (migration, batch) VALUES (%s, 3)",
                (f"2026_08_02_000001_create_{name}_table" if name == "preparaciones"
                 else f"2026_08_02_000002_create_{name}_table" if "ingrediente" in name
                 else f"2026_08_02_000003_create_{name}_table",)
            )
            print(f"  ✓ Tabla {name} creada")
        except Exception as e:
            print(f"  ! {name}: {e}")

    if not pending_sql:
        print("  ✓ Todas las migraciones ya están al día")

    conn.close()
    print("✓ Migraciones completas")


# ── Main ─────────────────────────────────────────────────────────────
if __name__ == "__main__":
    print("=== DEPLOY LIMPIO ===")
    ftp = make_ftp()
    print(f"✓ FTP conectado a {FTP_HOST}")
    step_delete(ftp)
    step_upload(ftp)
    ftp.quit()
    step_migrate()
    print("\n🎉 Deploy completo!")
