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

The application has no Composer, npm or other third-party runtime dependencies.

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

`database/schema.sql` creates the `water_bill_management` database and its four primary entities. It includes supporting columns and constraints needed for account linking, bill generation and record history.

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
3. Open phpMyAdmin at `http://localhost/phpmyadmin`.
4. Import `database/schema.sql`.
5. Import `database/seed.sql`.
6. Open `http://localhost/waterBill/`.

The local XAMPP database defaults are `127.0.0.1`, database `water_bill_management`, user `root` and an empty password. For another environment, configure `DB_HOST`, `DB_NAME`, `DB_USER` and `DB_PASS` in the PHP/Apache process environment; do not put production credentials in tracked files. `APP_DEBUG` is off by default. Enable it only in a local development environment when needed.

If the project folder name or URL path changes, update `BASE_URL` in `config/config.php`.

### Initial demo account setup

The seed file contains sample account rows with password hashes, but plaintext passwords are intentionally not included in this repository. Before using a seeded account, generate a private password hash locally:

```powershell
C:\xampp\php\php.exe -r "echo password_hash('CHOOSE_A_PRIVATE_PASSWORD', PASSWORD_DEFAULT), PHP_EOL;"
```

Update the desired local demo account's `users.password_hash` value in phpMyAdmin using the generated hash. Do not commit the plaintext password or generated hash. Alternatively, register a customer account through the application; public staff registrations must be approved by an administrator.

**Reset warning:** `schema.sql` drops and recreates the four project tables. Importing it deletes existing project data. `seed.sql` clears and reloads sample rows. Do not re-import either file if you need to keep records entered during a demonstration.

For an older database created before staff approval was added, import `database/add_staff_approval_status.sql` once. Do not re-import `schema.sql` to apply that upgrade.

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

The suite checks PHP syntax throughout the project and runs 14 validation checks. To run only those input-validation tests:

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
- Replace local demo data and rotate all demo passwords before deployment.
- Restrict database access to the application and use a dedicated database account on hosted environments.

## GitHub repository

Required repository name: `BIT-Y3-G1-224004106-OnlineWaterBillManagement`
Repository URL: `https://github.com/joyeuxfilsizere/BIT-Y3-G1-224004106-OnlineWaterBillManagement`

## Author

**IZERE JOYEUX FILS**
Registration number: **224004106**
BIT, Year 3, Group **G1**
