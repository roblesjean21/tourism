# Hostinger Deployment Guide — EcoLoop Tourism Management System

All files needed to deploy to Hostinger Shared / Web Hosting are in this `hostinger-deploy` folder:
- `tourism-management-system-hostinger.zip` — Production-ready Laravel 7 bundle (includes `vendor/`, compiled `public/css/app.css`, `public/images/`, root `.htaccess`, and `.env` template)
- `tourism_management_system.sql` — Full MySQL dump of all 13 tables, demo accounts, destinations, time slots, vendors, alerts, and reports

---

## Step-by-Step Deployment in Hostinger hPanel

### 1. Set PHP Version (Required for Laravel 7)
1. In Hostinger hPanel, open **Websites → Manage** for your target site.
2. Go to **Advanced → PHP Configuration**.
3. Select **PHP 7.4** or **PHP 8.0** (avoid PHP 8.2/8.3 for Laravel 7) and save.

### 2. Create MySQL Database & Import SQL
1. Go to **Databases → Management**.
2. Create a new database and MySQL user (note down the exact `Database Name`, `Username`, and `Password` — Hostinger prefixes them with `uXXXXXXXXX_`).
3. Open **Databases → phpMyAdmin**, click your new database on the left, open the **Import** tab, and upload `tourism_management_system.sql`.

### 3. Upload & Extract the Application Bundle
1. Go to **Files → File Manager** and open `public_html`.
2. (If replacing a draft/placeholder site) delete any default `default.php` / `index.html` inside `public_html`.
3. Upload `tourism-management-system-hostinger.zip` into `public_html`, right-click it, and click **Extract** into `.` (so `app/`, `public/`, `vendor/`, `.htaccess`, and `.env` sit directly inside `public_html/`).
4. Delete `tourism-management-system-hostinger.zip` from `public_html` after extracting.

### 4. Configure `.env` with Your Hostinger Credentials
1. In **File Manager**, double-click `.env` inside `public_html` (enable *Show Hidden Files* in File Manager settings if you don't see `.env` and `.htaccess`).
2. Update these 4 lines with your actual domain and Step 2 database values:
   ```env
   APP_URL=https://your-domain.com
   DB_DATABASE=uXXXXXXXXX_yourdb
   DB_USERNAME=uXXXXXXXXX_youruser
   DB_PASSWORD=your_mysql_password
   ```
3. Save `.env`.

### 5. Verify Folder Permissions & Test
1. Confirm `storage/` (and subfolders `storage/framework`, `storage/logs`) and `bootstrap/cache/` have permissions **755**.
2. Visit `https://your-domain.com` and test signing in at `/login` with any account:
   - Tourist: `tourist@tourism.test` / `password`
   - Admin / LGU: `lgu@tourism.test` / `password`
   - Destination Manager: `manager@tourism.test` / `password`
   - Local Vendor: `vendor@tourism.test` / `password`
   - Safety / Emergency: `safety@tourism.test` / `password`
   - Registered account: `roblesjean858@gmail.com`
