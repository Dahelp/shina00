"""Upload tracked website files only. Never delete remote files."""
import ftplib
import io
import os
from pathlib import Path, PurePosixPath
import subprocess


def main():
    required = ('FTP_SERVER', 'FTP_USERNAME', 'FTP_PASSWORD')
    for name in required:
        if not os.environ.get(name):
            raise SystemExit('Missing GitHub secret or variable: ' + name)
    root = os.environ['FTP_PATH']
    if root != '/':
        raise SystemExit('Unexpected deployment directory')
    files = subprocess.check_output(
        ['git', 'ls-files', '-z', '--', 'shina00.ru/']
    ).decode().split('\0')
    files = [p for p in files if p]
    if not files:
        raise SystemExit('No tracked website files')
    for name in files:
        rel = PurePosixPath(name).relative_to('shina00.ru')
        if rel.name in ('config.php', 'setting.php', '.env') or '..' in rel.parts:
            raise SystemExit('Protected configuration file: ' + name)
        if Path(name).is_symlink():
            raise SystemExit('Symlinks cannot be deployed')
    with ftplib.FTP(timeout=60) as ftp:
        ftp.connect(os.environ['FTP_SERVER'], 21)
        ftp.login(os.environ['FTP_USERNAME'], os.environ['FTP_PASSWORD'])
        # This FTP account is jailed directly to /www/shina00.ru/.
        ftp.cwd(root)
        header = io.BytesIO()
        ftp.retrbinary('RETR views/bypshop/includes/shapka.inc.php', header.write)
        existing = header.getvalue()
        if b'shina00@yandex.ru' not in existing or b'Shina00' not in existing:
            raise SystemExit('Remote header does not identify shina00; no files uploaded')
        try:
            ftp.cwd(root)
        except ftplib.error_perm:
            print('Login directory: ' + ftp.pwd())
            ftp.cwd('/')
            print('FTP root entries: ' + ', '.join(ftp.nlst()))
            raise SystemExit('Configured website directory unavailable; no files uploaded')
        for name in files:
            rel = PurePosixPath(name).relative_to('shina00.ru')
            ftp.cwd(root)
            for part in rel.parts[:-1]:
                try:
                    ftp.cwd(part)
                except ftplib.error_perm:
                    ftp.mkd(part)
                    ftp.cwd(part)
            temporary = '.' + rel.name + '.deploy-tmp'
            with open(name, 'rb') as source:
                ftp.storbinary('STOR ' + temporary, source)
            ftp.rename(temporary, rel.name)
            print('Uploaded ' + str(rel))


if __name__ == '__main__':
    main()
