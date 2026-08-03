#!/usr/bin/env python3
"""
Sube al servidor solo los archivos que cambiaron desde el último commit deployado.
Uso: python3 scripts/update_ftp.py [--dry-run]
"""

import ftplib, ssl, os, sys, subprocess

FTP_HOST = "ftp.armandozabala.dev"
FTP_PORT = 21
FTP_USER = "qneiynco@pasteleria.armandozabala.dev"
FTP_PASS = "Arm.Dri2704"

LOCAL_ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
DRY_RUN    = "--dry-run" in sys.argv

# Directorios que incluye el update (excluye vendor, node_modules, etc.)
INCLUDE_DIRS = {
    "app", "bootstrap", "config", "database",
    "public/css", "public/js", "public/mix-manifest.json",
    "resources", "routes", "storage/app",
}

# Archivos raíz que se incluyen siempre
INCLUDE_ROOT_FILES = {
    "artisan", "composer.json",
}

# Archivo que registra el commit del último deploy
DEPLOY_TAG_FILE = os.path.join(LOCAL_ROOT, ".last_deployed_commit")


def make_ftp():
    ctx = ssl.create_default_context()
    ctx.check_hostname = False
    ctx.verify_mode = ssl.CERT_NONE
    ftp = ftplib.FTP_TLS(context=ctx)
    ftp.connect(FTP_HOST, FTP_PORT, timeout=30)
    ftp.auth(); ftp.login(FTP_USER, FTP_PASS); ftp.prot_p(); ftp.set_pasv(True)
    return ftp


def ftp_mkdirs(ftp, remote_path):
    parts = [p for p in remote_path.split("/") if p]
    cur = ""
    for p in parts:
        cur += "/" + p
        try: ftp.mkd(cur)
        except: pass


def upload_file(ftp, local_path, remote_path):
    ftp_mkdirs(ftp, os.path.dirname(remote_path))
    with open(local_path, "rb") as f:
        ftp.storbinary(f"STOR {remote_path}", f)
    print(f"  ↑ {remote_path}")


def get_changed_files(since_commit):
    """Devuelve archivos modificados desde el commit dado."""
    try:
        result = subprocess.run(
            ["git", "diff", "--name-only", since_commit, "HEAD"],
            capture_output=True, text=True, cwd=LOCAL_ROOT
        )
        return [f.strip() for f in result.stdout.splitlines() if f.strip()]
    except Exception as e:
        print(f"Error obteniendo diff: {e}")
        return []


def should_include(rel_path):
    """Verifica si el archivo debe incluirse en el update."""
    norm = rel_path.replace("\\", "/")
    if norm in INCLUDE_ROOT_FILES:
        return True
    for d in INCLUDE_DIRS:
        if norm.startswith(d + "/") or norm == d:
            return True
    return False


def get_last_deployed_commit():
    if os.path.exists(DEPLOY_TAG_FILE):
        with open(DEPLOY_TAG_FILE) as f:
            return f.read().strip()
    return None


def save_deployed_commit(commit):
    result = subprocess.run(
        ["git", "rev-parse", "HEAD"],
        capture_output=True, text=True, cwd=LOCAL_ROOT
    )
    head = result.stdout.strip()
    with open(DEPLOY_TAG_FILE, "w") as f:
        f.write(head)
    return head


def deploy_changed():
    last_commit = get_last_deployed_commit()

    if not last_commit:
        print("⚠  No hay registro de deploy anterior.")
        print("   Ejecuta primero el deploy completo (deploy_ftp.py).")
        print("   Para forzar update completo de archivos de app, usa --force-all\n")
        if "--force-all" not in sys.argv:
            sys.exit(1)
        changed_files = None
    else:
        print(f"Último deploy: {last_commit[:8]}")
        changed = subprocess.run(
            ["git", "log", "--oneline", f"{last_commit}..HEAD"],
            capture_output=True, text=True, cwd=LOCAL_ROOT
        )
        commits_since = [l for l in changed.stdout.splitlines() if l]
        if not commits_since:
            print("✓ No hay cambios desde el último deploy.")
            return
        print(f"Commits nuevos ({len(commits_since)}):")
        for c in commits_since:
            print(f"  {c}")
        changed_files = get_changed_files(last_commit)

    if changed_files is not None:
        files_to_upload = [f for f in changed_files if should_include(f)]
        if not files_to_upload:
            print("\n✓ Sin archivos relevantes para subir.")
            return
    else:
        # force-all: sube todos los directorios de app
        files_to_upload = []
        for inc in INCLUDE_DIRS:
            local_path = os.path.join(LOCAL_ROOT, inc.replace("/", os.sep))
            if os.path.isfile(local_path):
                files_to_upload.append(inc)
            elif os.path.isdir(local_path):
                for dp, _, fns in os.walk(local_path):
                    for fn in fns:
                        la = os.path.join(dp, fn)
                        files_to_upload.append(os.path.relpath(la, LOCAL_ROOT))
        for rf in INCLUDE_ROOT_FILES:
            if os.path.exists(os.path.join(LOCAL_ROOT, rf)):
                files_to_upload.append(rf)

    print(f"\nArchivos a subir: {len(files_to_upload)}")
    for f in files_to_upload:
        print(f"  {f}")

    if DRY_RUN:
        print("\n[DRY RUN] Sin cambios realizados.")
        return

    ftp = make_ftp()
    print("\nSubiendo...")
    for rel in files_to_upload:
        local_abs = os.path.join(LOCAL_ROOT, rel.replace("/", os.sep))
        if os.path.isfile(local_abs):
            upload_file(ftp, local_abs, "/" + rel.replace("\\", "/"))
    ftp.quit()

    head = save_deployed_commit(None)
    print(f"\n✓ Update completo. Commit deployado: {head[:8]}")


if __name__ == "__main__":
    deploy_changed()
