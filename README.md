# Online Water Bill Management System

**Application brand:** AquaFlow

**Student:** IZERE JOYEUX FILS

**Registration number:** 224004106

**Programme:** BIT, Year 3, Group G1

**Academic year:** Year 3

**Project title:** Online Water Bill Management System

## Project description

This PHP/MySQL application helps manage water customer records, meter readings and monthly bills. Staff record water usage and generate bills from readings. Customers can sign in to review their own bills, due dates and payment statuses.

## Objectives

- Replace paper or spreadsheet-based water billing records with a central application.
- Keep customer, meter-reading and bill information linked and organized.
- Calculate bill amounts from recorded water usage and the configured tariff.
- Give customers private access to their own billing history.
- Provide staff and administrators with role-appropriate management tools.

## Technologies

- PHP 8.0 or later
- MySQL or MariaDB with InnoDB
- PDO and prepared statements
- HTML, CSS and vanilla JavaScript
- XAMPP for local development

The application has no required Composer, npm or other third-party runtime dependencies. A `composer.json` file declares the `App\` PSR-4 namespace. `src/bootstrap.php` loads `vendor/autoload.php` when it exists and otherwise registers a small built-in autoloader, so Composer is optional.

## Project structure

The application follows the layered structure introduced in the course notes. Browser URLs are unchanged: Apache rewrites each legacy URL through the root `.htaccess` file into the single front controller.

```text
public/                Browser-facing files
  index.php            Front controller for pages, JSON search, logout and setup
  assets/              CSS, JavaScript and images (served as /waterBill/assets/...)
src/
  bootstrap.php        Autoloading, configuration, helpers and error handling
  Controllers/         Page controllers and the JSON search API controller
  Models/              PDO-backed data access classes
  Services/            Validators that check request input
  Support/             Auth, CSRF, database, flash, request/response, router, URL and view
  Views/               Page templates and shared layouts
config/                Application, database and optional local settings
database/              Schema, seed data and upgrade SQL
tests/                 Validation test runner and input-validation tests
.htaccess              Maps existing URLs into public/index.php and blocks source paths
composer.json          Optional PSR-4 autoload configuration for the App\ namespace
```

A request follows this path: Apache `.htaccess` → `public/index.php` → router → controller → validator/model → view. Controllers do not contain SQL or validation rules, and views receive prepared data. Security helpers such as CSRF tokens, authentication checks and escaping remain in the shared support layer.

## Main features

### Customers

- Register and sign in to a customer account.
- View the associated meter number and personal bills.
- Review billing periods, usage, amount due, due date and payment status.

### Staff

- Manage customer records.
- Record, edit and review meter readings.
- Generate bills from readings and maintain bill details and payment statuses.
- Search customer and bill records.

### Administrators

- View system totals and manage user accounts.
- Create active staff accounts.
- Review public staff signups, which require approval before sign-in.

Authentication uses PHP sessions, password hashes, role checks and CSRF tokens. Customer billing data is selected using the signed-in account rather than a customer ID supplied by the browser.

## Database design

`database/schema.sql` creates the four primary entities in the currently selected database. Create the database first, then select it before importing the schema. The schema includes supporting columns and constraints needed for account linking, bill generation and record history.

| Entity | Purpose and relationships |
|---|---|
| `users` | Login accounts, unique usernames and emails, password hashes, roles, account status and creation time. |
| `customers` | Customer name, unique meter number and address. Optional unique `user_id` links a customer profile to a customer login. |
| `meter_readings` | Usage by customer and date. `customer_id` references `customers`; `reader_id` references the staff member in `users`. |
| `bills` | Customer, billing month, amount, status and due date. `reading_id` links the bill to its source reading. |

Foreign keys, unique constraints and indexes protect the relationships and prevent duplicate meter numbers, same-day readings for a customer, and multiple bills for the same customer/month or reading. All four tables use InnoDB.

The demonstration tariff is configured in `config/config.php` as `PRICE_PER_UNIT` (500 RWF per unit). Change it there to adjust new bill calculations.

## Installation and local run (XAMPP on Windows)

1. Copy the project folder to `C:\xampp\htdocs\waterBill`.
2. Start Apache and MySQL from the XAMPP Control Panel.
3. Open phpMyAdmin at `http://localhost/phpmyadmin` and create a database named `water_bill_management`.
4. Select that database, then import `database/schema.sql` followed by `database/seed.sql`.
5. Open `http://localhost/waterBill/`.

The repository root must remain the `waterBill` folder so the existing URLs continue to work. Apache must have `mod_rewrite` enabled and allow `.htaccess` overrides (`AllowOverride All` or at least `FileInfo`); XAMPP enables both by default. The root `.htaccess` serves pages through `public/index.php`, maps `/waterBill/assets/...` to `public/assets/...`, and denies direct access to `config`, `database`, `src`, `tests` and the course-notes folder.

The local XAMPP database defaults are `127.0.0.1`, database `water_bill_management`, user `root` and an empty password. For another environment, copy `config/local.example.php` to the ignored `config/local.php` and enter the database host, name, username and password there, or configure `DB_HOST`, `DB_NAME`, `DB_USER` and `DB_PASS` in the PHP process environment. Never commit production credentials. `APP_DEBUG` is off by default; enable it only in local development.

If the project folder name or URL path changes, update `BASE_URL` in `config/local.php`. Use an empty string when the app is installed at the domain root.

### Initial demo account setup

The seed file contains sample account rows with password hashes, but plaintext passwords are intentionally not included in this repository. Before using a seeded account, generate a private password hash locally:

```powershell
C:\xampp\php\php.exe -r "echo password_hash('CHOOSE_A_PRIVATE_PASSWORD', PASSWORD_DEFAULT), PHP_EOL;"
```

Update the desired local demo account's `users.password_hash` value in phpMyAdmin using the generated hash. Do not commit the plaintext password or generated hash. Alternatively, register a customer account through the application; public staff registrations must be approved by an administrator.

**Reset warning:** `schema.sql` drops and recreates the four project tables. Importing it deletes existing project data. `seed.sql` clears and reloads sample rows. Do not re-import either file if you need to keep records entered during a demonstration.

For an older database created before staff approval was added, select that database in phpMyAdmin and import `database/add_staff_approval_status.sql` once. Do not re-import `schema.sql` to apply that upgrade.

## Free live-demo deployment

GitHub hosts the source code, not the PHP application. For a student demo, use a free shared host that currently offers PHP 8+, MySQL/MariaDB, HTTPS and phpMyAdmin (InfinityFree is one commonly used option; verify its current signup availability and plan limits before relying on it). Free plans may have uptime, storage or resource limits and are not intended for sensitive or production data.

1. Create a hosting account and a site/subdomain in the provider's control panel.
2. Create a MySQL database and user there. Keep the provider's database host, full database name, username and password private.
3. Open the provider's phpMyAdmin, select the newly created database, then import `database/schema.sql` and `database/seed.sql`.
4. Upload the project files and directories (`public/`, `src/`, `config/`, `database/`, `tests/`, `composer.json` and the root `.htaccess`) into the site's document root using the provider's file manager or FTP. Preserve the `.htaccess` file and the `public/` directory layout. Do not upload local notes or test credentials.
5. Copy `config/local.example.php` to `config/local.php` on the host. Enter the provider's database settings and set `BASE_URL` to `''` if the site is served from the domain root. Keep `APP_DEBUG` false. The private file is Git-ignored and the config directory denies direct web access on Apache hosts.
6. Set a private password for the seeded administrator account: generate a PHP password hash locally and update that account's `users.password_hash` in the hosted database. Do not put the password or hash in GitHub or this chat.
7. Enable HTTPS, open the public URL and test registration, sign-in, customer billing and staff/admin actions. `test_connection.php` only responds to local loopback requests, so it is intentionally not a public health-check URL.

The final demo URL is assigned by the hosting provider after account and site creation; it cannot be generated from the GitHub repository URL.

## Usage

- Landing page: `/`
- Register: select Register on the landing page; the form opens in a modal.
- Sign in: select Sign in on the landing page; the form opens in a modal.
- After sign-in, the dashboard and navigation depend on the account role.
- Staff and administrators use the Customers, Readings and Bills pages.
- Administrators also manage accounts and staff approvals through Users.
- Customers see only their own dashboard and billing history.

## Validation and database check

Run PHP syntax checks and the input-validation test suite from PowerShell:

```powershell
cd "C:\xampp\htdocs\waterBill"
C:\xampp\php\php.exe tests\Run-Validation.php
```

The suite checks PHP syntax for every PHP file in the project and runs 14 validation checks through the same service-layer validators used by the controllers. To run only those input-validation tests:

```powershell
C:\xampp\php\php.exe tests\validation_test.php
```

With Apache and MySQL running and the schema imported, open `http://localhost/waterBill/test_connection.php` from the local machine to check the database connection, tables and sample-data counts. The diagnostic page only responds to loopback requests.

See [TEST_PLAN.md](./TEST_PLAN.md) for functional test cases and expected outcomes.

## Screenshots

No screenshots are currently included. Add screenshots of the landing page, role dashboards and management pages here after capturing them from a local run. Do not include real customer information or credentials in screenshots.

## Security and deployment notes

- Keep `.env` files, production credentials, logs and local overrides out of version control; see `.gitignore`.
- The committed database configuration uses only local XAMPP fallback values and supports environment overrides.
- `APP_DEBUG` defaults to false. Do not enable it on a public deployment.
- Use HTTPS in production; session cookies are marked secure when HTTPS is detected.
- Only `public/` contains browser-facing files. Configuration, application code, tests and database scripts are blocked by the root `.htaccess`; keep that file when deploying on Apache.
- Replace local demo data and rotate all demo passwords before deployment.
- Restrict database access to the application and use a dedicated database account on hosted environments.

## GitHub repository

Required repository name: `BIT-Y3-G1-224004106-OnlineWaterBillManagement`
Repository URL: `https://github.com/joyeuxfilsizere/BIT-Y3-G1-224004106-OnlineWaterBillManagement`

## Author

**IZERE JOYEUX FILS**
Registration number: **224004106**
BIT, Year 3, Group **G1**
