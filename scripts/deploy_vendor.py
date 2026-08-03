#!/usr/bin/env python3
"""Sube solo los subdirectorios de vendor/ que faltan en el servidor."""

import ftplib, os, ssl, sys, io

FTP_HOST = "ftp.armandozabala.dev"
FTP_PORT = 21
FTP_USER = "qneiynco@pasteleria.armandozabala.dev"
FTP_PASS = "Arm.Dri2704"

LOCAL_VENDOR = os.path.join(
    os.path.dirname(os.path.dirname(os.path.abspath(__file__))), "vendor"
)

# Paquetes que ya están en el servidor (del listado anterior)
ALREADY_UPLOADED = {
    "asm89", "autoload.php", "bin", "egulias", "filp",
    "guzzlehttp", "hamcrest", "mockery", "myclabs", "nikic",
    "nunomaduro", "phpoption", "ralouphie", "theseer",
}


def make_ftp():
    ctx = ssl.create_default_context()
    ctx.check_hostname = False
    ctx.verify_mode = ssl.CERT_NONE
    ftp = ftplib.FTP_TLS(context=ctx)
    ftp.connect(FTP_HOST, FTP_PORT, timeout=60)
    ftp.auth()
    ftp.login(FTP_USER, FTP_PASS)
    ftp.prot_p()
    ftp.set_pasv(True)
    print(f"✓ Conectado a {FTP_HOST}")
    return ftp


def ftp_mkdirs(ftp, remote_path):
    parts = [p for p in remote_path.split("/") if p]
    current = ""
    for part in parts:
        current += "/" + part
        try:
            ftp.mkd(current)
        except ftplib.error_perm:
            pass


def upload_file(ftp, local_path, remote_path):
    ftp_mkdirs(ftp, os.path.dirname(remote_path))
    with open(local_path, "rb") as f:
        try:
            ftp.storbinary(f"STOR {remote_path}", f)
            sys.stdout.write(f"  ↑ {remote_path}\n")
            sys.stdout.flush()
        except ftplib.all_errors as e:
            sys.stderr.write(f"  ✗ {remote_path}: {e}\n")


def upload_dir(ftp, local_dir, remote_dir):
    for dirpath, dirnames, filenames in os.walk(local_dir):
        dirnames.sort()
        for filename in sorted(filenames):
            local_abs = os.path.join(dirpath, filename)
            rel = os.path.relpath(local_abs, local_dir)
            remote = remote_dir + "/" + rel.replace("\\", "/")
            upload_file(ftp, local_abs, remote)


def deploy():
    ftp = make_ftp()
    total = 0

    entries = sorted(os.listdir(LOCAL_VENDOR))
    missing = [e for e in entries if e not in ALREADY_UPLOADED]

    print(f"\nPaquetes a subir ({len(missing)}): {', '.join(missing)}\n")

    for entry in missing:
        local_path = os.path.join(LOCAL_VENDOR, entry)
        remote_path = f"/vendor/{entry}"

        if os.path.isfile(local_path):
            upload_file(ftp, local_path, remote_path)
            total += 1
        elif os.path.isdir(local_path):
            print(f"\n── vendor/{entry} ──")
            upload_dir(ftp, local_path, remote_path)
            total += 1

    print(f"\n✓ Completado — {total} entradas subidas.")
    ftp.quit()


if __name__ == "__main__":
    deploy()
