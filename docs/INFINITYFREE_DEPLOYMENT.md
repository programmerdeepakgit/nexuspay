# InfinityFree deployment

1. Create a MySQL database in the hosting control panel and copy its exact host, database name, username, and password.
2. Upload the contents of `htdocs/` to the hosting account's `htdocs/` directory.
3. Keep `config.local.php` private and outside version control. Use the installer to create it if the current installer supports your setup.
4. Ensure `storage/`, `storage/uploads/`, and `storage/logs/` exist and are writable by PHP using the least permissive permissions that work.
5. Enable HTTPS and visit `/install.php`.
6. Set a long unique admin password, complete installation, and then remove/disable installer access if the installer instructions require it.
7. Sign in to `/admin.php`, verify UPI recipient details, and create a low-value test link for controlled testing.
8. Submit a test record and verify the pending status page. Only mark a real record confirmed after checking the merchant bank/UPI statement.

## Upgrade

- Back up the current website files and database first.
- Upload updated application files without overwriting `config.local.php` or deleting `storage/` customer uploads.
- Apply only migrations that are not already applied. The current analytics extension can also initialize itself at runtime.
- Verify login, link creation, checkout, screenshot access, status tracking, and manual review after upgrade.

## Hosting limitations to verify

InfinityFree plan capabilities can change. Test PHP version/extensions, upload limits, outbound email, external HTTP requests, cron availability, request execution time, storage permissions, and database limits on the actual account. The base app does not require a permanently running process. Do not rely on background workers or guaranteed cron execution.
