# BD BARTA Professional E-Paper CMS V2

## Main modules
- PDF upload and page rendering to WebP/JPG
- Flip-book reader powered by StPageFlip (CDN)
- Page reorder with drag and drop
- Responsive reader controls: next/previous, zoom, fullscreen, grid mode
- Roles: admin, editor, reporter
- Advertisement management with placement and date window
- Edition date/type archive
- Settings for brand name, tagline and footer

## Requirements
- PHP 8.1+, PDO MySQL, Fileinfo
- MySQL 5.7+ / MariaDB 10.4+
- For PDF conversion: Poppler `pdftoppm` installed and built with WebP support, OR Imagick PHP extension with PDF/Ghostscript support
- PHP upload limits at least 80M; execution time and memory suitable for PDF conversion
- Writable `uploads/` directories

## Install
1. Create database and import `database.sql` using phpMyAdmin.
2. Edit `config/config.php` DB credentials.
3. Upload all files to hosting document root.
4. Ensure `uploads/` is writable by PHP.
5. Open `/install.php`, create the first admin account (password 12+ chars).
6. Delete `install.php` immediately.
7. Login at `/admin/login.php`.
8. Create edition and save, upload its PDF. Set edition status Published.
9. Create editor/reporter accounts via User Management. Reporter role is intentionally read-only in this starter build; editor/admin manage editions.
10. Add ad banners from Advertisement Management.

## PDF conversion details
Default driver is `pdftoppm` and output format WebP. The server must support `pdftoppm -webp`. If it does not, use `config/pdf.driver = imagick` (requires Imagick + Ghostscript) or change format to `jpeg` and ensure Poppler JPEG output is supported. The application rejects non-PDF uploads and caps upload size from config.

## Production hardening
- HTTPS required.
- Keep `install.php` deleted.
- Configure Nginx/Apache to deny script execution in uploads (the included `.htaccess` only works on Apache).
- Set least-privilege DB user, strong passwords, backups and monitoring.
- Add rate limiting, 2FA, audit logs and review authorization before production.
- External PageFlip JS and Google Fonts load from CDN; self-host these assets if offline operation is required.
- Large PDF conversion can time out on shared hosting; use a VPS/queue worker for large editions.
- This is a functional starter release, not a security-audited production enterprise system.

## Role matrix
- Admin: full user/settings and editorial access
- Editor: manage editions, PDFs, page order and ads
- Reporter: public site access and dashboard view only in this starter release
