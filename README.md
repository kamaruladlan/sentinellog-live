# SentinelLog – Security Incident Register

SentinelLog is a small web-based management system for an IT team to **record, view, update and delete security incidents**.
It was built for **BICS 2306 Software Engineering (Sem 1, 2026/2027)** with **Laravel + MySQL**.

## Modules (4)

| # | Module | What it does |
|---|--------|--------------|
| 1 | Authentication | Log in / log out. Two roles: **IT Staff** and **IT Team Lead** |
| 2 | Incident Management (CRUD) | Record (Create), View list + details (Read), Update, Delete (Team Lead only) |
| 3 | Search & Filter | Search by title / reference no. / asset; filter by status, severity, category |
| 4 | Dashboard | Totals by status and severity, and a "needs attention" list of open High/Critical incidents |

## What is in this folder

Only the files we wrote are here. They go **on top of** a fresh Laravel project. Setup step 3 tells you how.

```
app/Http/Controllers/AuthController.php
app/Http/Controllers/DashboardController.php
app/Http/Controllers/IncidentController.php
app/Models/Category.php
app/Models/Incident.php
app/Models/User.php                 (replaces Laravel's default)
database/migrations/2026_11_25_000001_add_role_to_users_table.php
database/migrations/2026_11_25_000002_create_categories_table.php
database/migrations/2026_11_25_000003_create_incidents_table.php
database/seeders/DatabaseSeeder.php (replaces Laravel's default)
public/css/sentinellog.css
resources/views/...                 (layout, login, dashboard, incidents/*)
routes/web.php                      (replaces Laravel's default)
tests/Feature/RecordIncidentTest.php
```

## Setup (Windows + XAMPP)

### 1. Install the tools (each member)
- **XAMPP**: you need Apache and MySQL. Choose a version whose PHP meets the requirement of the Laravel version you install. Check the "Server Requirements" on laravel.com/docs.
- **Composer**: https://getcomposer.org. During setup, point it to `C:\xampp\php\php.exe`.
- **Git**: https://git-scm.com
- **VS Code**: optional, but recommended.

In `C:\xampp\php\php.ini`, make sure these lines do **not** start with `;`:
`extension=zip`, `extension=fileinfo`, `extension=pdo_mysql`, `extension=mbstring`, `extension=openssl`.

### 2. Create a fresh Laravel project
```bash
cd C:\xampp\htdocs
composer create-project laravel/laravel sentinellog
```

### 3. Copy our files in
Copy every folder from this package (`app`, `database`, `public`, `resources`, `routes`, `tests`) into `C:\xampp\htdocs\sentinellog`.
Choose **Replace** when Windows asks.

### 4. Create the database
1. Start **Apache** and **MySQL** in the XAMPP Control Panel.
2. Open http://localhost/phpmyadmin.
3. Create a new database named `sentinellog` with collation `utf8mb4_unicode_ci`.

### 5. Point Laravel to MySQL
Open `sentinellog\.env` and set:
```
APP_NAME=SentinelLog
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sentinellog
DB_USERNAME=root
DB_PASSWORD=
```
Delete the `#` in front of these lines if there is one.

### 6. Build the tables and sample data, then run
```bash
cd C:\xampp\htdocs\sentinellog
php artisan migrate:fresh --seed
php artisan serve
```
Open **http://127.0.0.1:8000** in Google Chrome.

| Role | Email | Password |
|------|-------|----------|
| IT Team Lead (can delete) | lead@sentinellog.test | password |
| IT Staff | staff@sentinellog.test | password |

### 7. Run the automated tests (optional)
```bash
php artisan test
```

## Team workflow with GitHub

**The leader (once):**
1. On github.com, click **New repository** and name it `sentinellog`. Leave "Add a README" unticked.
2. Do steps 1–6 above on your own PC, then run this in the `sentinellog` folder:
   ```bash
   git init
   git add .
   git commit -m "SentinelLog prototype"
   git branch -M main
   git remote add origin https://github.com/<your-username>/sentinellog.git
   git push -u origin main
   ```
   Laravel's own `.gitignore` already keeps `.env` and `vendor/` out of the repository.
3. On GitHub, open **Settings → Collaborators** and invite each member.

**Each member:**
```bash
cd C:\xampp\htdocs
git clone https://github.com/<leader-username>/sentinellog.git
cd sentinellog
composer install
copy .env.example .env
php artisan key:generate
```
Next, edit `.env` as in step 5 and create the database as in step 4. Then run `php artisan migrate:fresh --seed` and `php artisan serve`.

**Before you change anything**, run `git pull`. **After a change**, run `git add .`, then `git commit -m "what you changed"`, then `git push`.

## Business rules (used in the test cases)
- Title: required, at most **150** characters.
- Category, Severity (Low / Medium / High / Critical), Status (Open / Investigating / Resolved / Closed): required.
- Affected asset: required, at most 100 characters.
- Date detected: required, **cannot be later than today**.
- Description: required, **10 to 2000** characters.
- Action taken: optional.
- The reference number is generated automatically as `INC-YYYY-NNNN`.
- Only the **IT Team Lead** can delete an incident.
- If the severity is **Critical**, the system shows an alert to notify the Team Lead.

## Troubleshooting
- **"could not find driver"**: enable `extension=pdo_mysql` in php.ini, then restart your terminal.
- **"Access denied for user root"**: check `DB_PASSWORD` in `.env`. XAMPP's default password is empty.
- **The page has no styling**: make sure `public/css/sentinellog.css` was copied.
- **Changes to `.env` do nothing**: run `php artisan config:clear`.
