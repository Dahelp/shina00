# shina00.ru

Commit and push to main to publish changed website files. A local commit alone does not publish. GitHub Actions uploads added or modified files under shina00.ru/. Remote deletions are never automatic.

The initial source import uses [skip deploy]: this local snapshot predates production. This marker skips deployment for any repository-only change. Manual Actions -> Deploy production -> Run workflow uploads ALL tracked website files; use it only when a full upload is intended.

The FTP account opens /www/shina00.ru/ as /. Deployment verifies the existing header identifies Shina00. Required repository secrets: FTP_SERVER, FTP_USERNAME, FTP_PASSWORD.

.gitignore excludes server configuration, legacy FTP import and AJAX test scripts containing hardcoded passwords, userfiles/, CSV import folders, generated XML feeds and sitemap, caches, temporary files, logs, database dumps and private keys. Existing copies stay on the server. Never force-add these files.

Templates, CSS, JavaScript, bundled libraries, static design assets, application and administration code are tracked. Before adding an excluded legacy script, move its credentials to server configuration and review it.
