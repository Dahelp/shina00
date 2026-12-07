# shina00.ru

Push to `main` publishes tracked files from `shina00.ru/` to `/www/shina00.ru/` via FTP. Local commits must be pushed to GitHub to publish. Manual deployment is available under Actions → Deploy production → Run workflow.

Required repository secrets: `FTP_USERNAME`, `FTP_PASSWORD`, `FTP_SERVER` (the server can alternatively be a repository variable).

Only the modified header is tracked initially. The rest of the website remains on the server. Add other reviewed website files explicitly with `git add -f path` when they need version control and deployment. Never commit database credentials, `config.php`, `setting.php`, uploads, or exports. Deployment does not delete remote files. Each uploaded file is renamed into place after transfer.
