# Water Bill Management System Test Plan

Tests were run against the local XAMPP database. Temporary test records were removed after each test.

## Validate with PowerShell

Run the input-validation tests from PowerShell:

```powershell
cd "C:\xampp\htdocs\waterBill"
C:\xampp\php\php.exe tests\validation_test.php
```

Expect `14 validation checks passed.` These tests load `src/bootstrap.php` and exercise the service-layer validators without needing MySQL. To also check PHP syntax throughout the project, run the full validation script:

```powershell
C:\xampp\php\php.exe tests\Run-Validation.php
```

If PHP is on your `PATH`, use `php tests\validation_test.php` or `php tests\Run-Validation.php` instead.

To validate the XAMPP database connection and imported tables, start Apache and MySQL in the XAMPP Control Panel, then run:

```powershell
$response = Invoke-WebRequest -Uri 'http://localhost/waterBill/test_connection.php' -UseBasicParsing
$response.StatusCode
$response.Content
```

Confirm the status is `200`, the page says `Database connection successful`, and the `users`, `customers`, `meter_readings` and `bills` tables are all marked `Ready`. This check requires `database/schema.sql` and `database/seed.sql` to have been imported. For test cases that require signing in or submitting forms, use a browser at `http://localhost/waterBill/` and verify the corresponding expected result below.

## Test scope

- Authentication and role-based access
- Front-controller routing and compatibility with existing URLs
- Service-layer input validation in `src/Services`
- Optional Composer autoloading with the built-in `App\` fallback
- Customer registration and staff approval
- Customer, meter-reading and bill management
- Bill calculation and payment status
- AJAX search
- Responsive shared UI, source-directory protection and PHP syntax

## Test cases

Each happy-path case is paired with at least one failure or security case.

| No. | Type | Feature | Input or action | Expected result | Status |
|---|---|---|---|---|---|
| 1 | Happy | Staff login | Sign in as `staff1` with the seeded password | Staff dashboard opens and displays system totals | Pass |
| 2 | Happy | Customer login | Sign in as `customer1` | Customer sees only their own billing history | Pass |
| 3 | Failure | Invalid login | Enter a wrong password | Login is refused and an error is shown | Pass |
| 4 | Failure | Blank login | Submit empty username and password | Validation prevents sign-in and required fields are indicated | Pass |
| 5 | Happy | Staff route access | Open customer, reading and bill pages as staff | All management pages load successfully | Pass |
| 6 | Failure | Customer role restriction | Open a staff-only customer page as a customer | Access is denied with HTTP 403 | Pass |
| 7 | Failure | Search role restriction | Call the search endpoint as a customer | Search data is denied with HTTP 403 | Pass |
| 8 | Happy | Customer registration | Register an account with unique customer details and matching passwords | Account is active and linked to a customer profile | Pass |
| 9 | Failure | Duplicate meter validation | Register a customer using an existing meter number | Registration is rejected with a duplicate-meter error | Pass |
| 10 | Failure | Password mismatch | Enter different password and confirmation values | Registration is rejected and the mismatch is explained | Pass |
| 11 | Happy | Staff signup | Register an account with the Staff account type | Signup is stored as Pending and approval is required | Pass |
| 12 | Failure | Pending staff login | Sign in before an administrator approves the Staff account | Sign-in is blocked with an approval message | Pass |
| 13 | Happy | Staff approval | Approve a Pending account as administrator | Account becomes Active and can access the Staff dashboard | Pass |
| 14 | Happy | Bill calculation | Record 3.5 units at 500 RWF per unit | Bill amount is 1,750 RWF | Pass |
| 15 | Failure | Negative usage | Submit `-1` units for a reading | Reading is rejected and a non-negative usage message appears | Pass |
| 16 | Happy | Payment update | Change a bill from Unpaid to Paid | Payment status is saved and remains Paid after reload | Pass |
| 17 | Happy | Reading correction | Change a reading from 3.5 units to 4 units | Related bill amount updates to 2,000 RWF | Pass |
| 18 | Happy | AJAX search | Search `Jean` while signed in as staff | Matching customer and bill results appear without reloading | Pass |
| 19 | Failure | Empty search | Search with an empty or whitespace-only query | No unrelated records are returned | Pass |
| 20 | Happy | Administrator account management | Open Users as administrator | Active and Pending accounts are listed; account actions are available | Pass |
| 21 | Happy | Shared CSS | Open public, authentication, staff, customer and administrator pages | Shared stylesheet loads on every tested route | Pass |
| 22 | Happy | Bill actions | Open Bills as staff and inspect bill rows | Update and delete controls remain visible and styled consistently | Pass |
| 23 | Happy | PHP syntax | Run `php -l` for project PHP files | All checked files pass without syntax errors | Pass |
| 24 | Failure | Database connection | Stop MySQL or use invalid database credentials | Application reports a database connection failure without exposing credentials | To verify |
| 25 | Happy | Valid username | Call `is_valid_username()` with `customer_1` | The function returns `true` | Pass |
| 26 | Failure | Invalid username | Call `is_valid_username()` with `ab` or `customer!` | The function returns `false` | Pass |
| 27 | Happy | Valid email | Call `is_valid_email()` with `customer@example.com` | The function returns `true` | Pass |
| 28 | Failure | Invalid email | Call `is_valid_email()` with `customer@` | The function returns `false` | Pass |
| 29 | Failure | Blank login fields | Call `validate_login_input('', '')` | Two validation errors are returned | Pass |
| 30 | Happy | Valid customer registration | Submit all required customer fields with matching passwords | `validate_registration_input()` returns no errors | Pass |
| 31 | Failure | Missing customer details | Submit a customer with an empty name, meter number or address | Validation returns the corresponding required-field errors | Pass |
| 32 | Failure | Invalid account type | Submit `account_type` as `other` | Registration is rejected with an account-type error | Pass |
| 33 | Failure | Short password | Submit a password shorter than 8 characters | Registration returns a minimum-length error | Pass |
| 34 | Failure | Password mismatch | Submit different password and confirmation values | Registration returns a confirmation-mismatch error | Pass |
| 35 | Happy | Valid staff registration | Submit a staff account with valid username, email and matching passwords | `validate_registration_input()` returns no customer-field errors | Pass |
| 36 | Happy | Existing URL compatibility | Open `/`, `/index.php`, `/login.php`, `/dashboard.php`, `/api/search.php` and the asset URLs | Every URL resolves through `public/index.php` with the same behavior and status as before the refactor | Pass |
| 37 | Failure | Source-directory protection | Request `/config/config.php`, `/database/`, `/src/bootstrap.php`, `/tests/validation_test.php` and a course-notes file | Apache denies direct access with HTTP 403 | Pass |
| 38 | Happy | Asset mapping | Request `/assets/css/style.css` and `/assets/js/search.js` | Files are served from `public/assets/` with HTTP 200 | Pass |
| 39 | Happy | Optional autoloading | Run the validation suite with no `vendor/` directory | The built-in autoloader resolves `App\Controllers`, `App\Models`, `App\Services` and `App\Support` classes | Pass |

## Acceptance criteria

- A test passes when the actual behavior matches the expected result.
- Every protected route must reject unauthenticated or unauthorized users.
- A failed action must leave existing records unchanged and show a clear error.
- No temporary test account or bill may remain in the database after testing.
