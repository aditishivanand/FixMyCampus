# FixMyCampus
A web-based campus infrastructure reporting and maintenance management system for BCCL504.

## Quick start (XAMPP on Windows)
1. Extract the ZIP. Copy the `FixMyCampus` folder into `C:\xampp\htdocs\`.
2. Start Apache and MySQL in XAMPP Control Panel. Ensure PHP has PDO MySQL and fileinfo enabled.
3. Open `http://localhost/phpmyadmin/`, choose Import, and import `FixMyCampus/database/schema.sql`. This creates the `fixmycampus` database.
4. Open Command Prompt and run:
   ```bat
   cd C:\xampp\htdocs\FixMyCampus
   C:\xampp\php\php.exe database\seed.php
   ```
5. Open `http://localhost/FixMyCampus/` in your browser.

For macOS XAMPP, the usual document root is `/Applications/XAMPP/xamppfiles/htdocs` and PHP CLI is `/Applications/XAMPP/xamppfiles/bin/php`. For Linux, use your Apache document root and `php database/seed.php`.

Default database settings: localhost TCP 127.0.0.1:3306, database fixmycampus, user root, empty password (local XAMPP defaults). Edit `config/database.php` or set FMC_DB_HOST, FMC_DB_PORT, FMC_DB_NAME, FMC_DB_USER, FMC_DB_PASSWORD to match your environment. Do not use root or an empty password on public hosting. PHP upload_max_filesize should be at least 5M and post_max_size at least 8M. The storage directory must be writable by PHP but not publicly accessible.

## Demo accounts
All demo accounts use password `Demo@12345`.
- Student: `student@fixmycampus.test`
- Admin: `admin@fixmycampus.test`
- Technician: `staff@fixmycampus.test`
- Other technicians: `staff2@fixmycampus.test` through `staff6@fixmycampus.test`.

The CLI seed creates 12 students, 6 technicians, one admin, 10 buildings, 20 rooms, 10 categories and 36 fictional complaints. It refuses to run if users already exist. Demo photographs are not seeded; upload your own test images.

## Demonstration
Use three separate browser profiles or browsers (private windows of the same profile can share cookies). Sign in as student, submit an issue, select building/room, upload a JPEG/PNG/WebP. Sign in as admin, open All complaints, verify, then assign a technician. Sign in as that technician, start the task and mark it resolved with remarks and an optional after image. The student's complaint detail updates every 12 seconds while visible. Submit feedback, inspect the history, export reports and verify SHA-256 evidence labels. A critical safety report is not a substitute for contacting security/emergency services.

## Architecture
HTML5/CSS/vanilla JavaScript/jQuery → AJAX/JSON → PHP PDO → MySQL. Evidence is stored in a protected directory and served through an authorization-checked endpoint. The schema uses 14 relational tables; see database/schema.sql. All page views are dispatched by index.php, role-based operations by api.php and common functions by bootstrap.php. assets/ contains local jQuery, stylesheet, JavaScript and text announcements. No frontend frameworks, external APIs or package manager dependencies. Bundled jQuery is 3.6.1 (available locally), which supports $.parseJSON.

## Deploying
Use PHP 8.1+ hosting with MySQL/MariaDB and HTTPS. Import schema.sql (if your host pre-creates the database, remove CREATE DATABASE and USE statements and select the assigned database). Configure a least-privilege DB user. Use SSH/terminal to run seed.php in a fresh demo database; replace all demo passwords or disable demo accounts before making the site public. Ensure Apache honors the included .htaccess files, especially storage/config/database/docs; verify HTTP 403 when attempting direct access. On non-Apache servers, configure equivalent deny rules; never expose private directories. Set production error logging and PHP upload limits. The included router.php is for local PHP built-in server testing only (`php -S 127.0.0.1:8000 router.php`); it is not a production server. Do not host this PHP backend on static-only hosting.

## Scope and limitations
This is an academic prototype, not an audited production service. PHP SHA-256 replaces the exact Node crypto.createHash() requirement by approval; moving text uses CSS animation. The heatmap is a schematic grid rather than real geospatial data. Staff workload is shown in the assignment dropdown, but automatic matching, advanced audit reports, fully configurable schedule, separate floor CRUD, contact inbox, date-range analytics and some of the original master prompt's finer dashboard/filter features are not implemented. Resume and bio-data use the same profile fields. No seeded evidence photos. Complaint search/filter is client-side after loading authorized records; AJAX is used for tracking, forms, notifications, locations and stats. Community evidence is visible to signed-in students on verified issues; users should not upload sensitive photos. The app is not deployed. The execution environment lacked a MySQL server and PDO MySQL driver, so live database workflows remain unverified; see docs/TESTING.md.
