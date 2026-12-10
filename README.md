
# BraBunBon Boarding House Management System

**IT-ELEC 1 — Final Project**

A web-based boarding house management system developed using Laravel, Blade, PHP, and MySQL.

---

## Project Description

The BraBunBon Boarding House Management System is designed for a fictional boarding house located in Mandaue City, Cebu, providing private rooms and shared bed spaces for students.

The system replaces manual accommodation inquiries, vacancy monitoring, and reservation recording with a centralized web-based platform. Students can browse available accommodations, view rental rates, submit reservation requests, track their reservation status, and send inquiries.

Administrators can manage accommodation records, monitor vacancies, review reservations, update reservation statuses, and access current management statistics through a protected administrative panel.

## Project Objectives

- Provide a convenient platform for browsing student accommodations.
- Maintain accurate accommodation capacity and vacancy information.
- Simplify reservation submission and status tracking.
- Support efficient accommodation and reservation management.
- Prevent inconsistent reservation and vacancy records through database transactions.
- Provide accommodation information through a database-backed JSON web service.

## Group Members

**Group Name: BraBunBon**

| Member | Role |
|---|---|
| Branzuela, Jim Louise P. | Frontend and Blade Developer; additional administrative and backend implementation |
| Bungaos, Frederic Konrad D. | Project Lead, Integrator, Quality Assurance, and Documentation |
| Bonganciso, Gian Lloyd B. | Database and Backend Developer |

## System Features

### Public Website

- Home page with featured accommodations
- About page
- Database-driven accommodation catalog
- Accommodation name search
- Accommodation category filtering
- Rental rates, capacity, and vacancy information
- Availability-based reservation buttons
- Student reservation request form
- Server-side reservation validation
- Unique reservation reference numbers
- Public reservation status tracking
- Validated Contact Us inquiry form
- Responsive desktop and mobile layouts

### Administrative Panel

- Administrator authentication
- Protected administrative routes
- Dynamic administrative dashboard
- Accommodation listing, search, filtering, and pagination
- Accommodation creation
- Accommodation editing
- Accommodation deletion with confirmation
- Duplicate accommodation name validation
- Automatic vacancy initialization and recalculation
- Protection of accommodations with reservation history
- Reservation listing and filtering
- Individual reservation details
- Reservation status management
- Automatic vacancy restoration
- Success and error notifications
- Administrator logout

### JSON Web Service

- Public read-only accommodation catalog endpoint
- Database-backed JSON response
- Related accommodation categories
- Current rental rates, capacity, and vacancies
- Dynamic accommodation availability
- No private student information included in the catalog response

## Technologies Used

| Technology | Purpose |
|---|---|
| Laravel 12 | Backend application framework |
| PHP | Server-side programming |
| Blade | Template engine |
| MySQL / MariaDB | Relational database |
| HTML5 | Website structure |
| CSS3 | Website design and responsiveness |
| JavaScript | Client-side interactions |
| Vite | Frontend asset compilation |
| Composer | PHP dependency management |
| npm | Frontend dependency management |
| PHPUnit | Automated application testing |
| XAMPP | Local development environment |
| Git and GitHub | Version control and collaboration |

## System Requirements

Install the following software before setting up the project:

- PHP 8.2 or later, compatible with the project's Composer dependencies
- Composer 2
- MySQL or MariaDB
- XAMPP or an equivalent local development environment
- Node.js compatible with Vite 7
- npm
- Git
- A modern web browser

Node.js 22.12 or a newer compatible release is recommended for frontend asset compilation.

Visual Studio Code is recommended but is not required.

Ensure the necessary Laravel PHP extensions, including PDO MySQL, are enabled.

---

## Installation and Setup

The following instructions are intended for a fresh local installation on Windows using XAMPP and PowerShell.

### Step 1 — Clone the Repository

Open PowerShell or a terminal and execute:

```powershell
git clone https://github.com/konradbungaos360-vivamax/ITELEC1-BraBunBon.git
cd ITELEC1-BraBunBon
```

If the repository has already been cloned, open its existing project directory instead.

### Step 2 — Start the Local Database Server

Open the XAMPP Control Panel and start MySQL.

Apache may also be started when accessing phpMyAdmin.

Open phpMyAdmin:

http://localhost/phpmyadmin

### Step 3 — Create the Development Database

Create a database named:

```text
boarding_house_db
```

Use the `utf8mb4_unicode_ci` collation where available.

Alternatively, execute the following SQL statement in phpMyAdmin:

```sql
CREATE DATABASE IF NOT EXISTS boarding_house_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
```

### Step 4 — Install PHP Dependencies

Execute:

```powershell
composer install
```

This installs the PHP dependencies specified in the project's Composer configuration and lockfile.

### Step 5 — Configure the Environment

For a fresh installation, create the local environment file:

```powershell
Copy-Item .env.example .env
```

Do not overwrite an existing configured `.env` file.

Open `.env` and configure the database settings according to your local MySQL or MariaDB installation.

Use the following local configuration as a guide:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=boarding_house_db
```

Set `DB_USERNAME` and `DB_PASSWORD` using your own local database credentials.

Private credentials must never be committed to GitHub.

Generate the application key for the new installation:

```powershell
php artisan key:generate
```

Clear the application cache:

```powershell
php artisan optimize:clear
```

### Step 6 — Execute Database Migrations and Seeders

For a new, empty development database, execute:

```powershell
php artisan migrate --seed
```

This creates the required database tables and populates the initial catalog data using the project's configured seeders.

Verify the migration status:

```powershell
php artisan migrate:status
```

The initial catalog should contain two accommodation categories and ten accommodation records.

For an existing installation containing reservation records, use:

```powershell
php artisan migrate
```

Do not reset or reseed an existing database unnecessarily.

### Step 7 — Install Frontend Dependencies

Execute:

```powershell
npm.cmd ci
```

The committed `package-lock.json` provides reproducible frontend dependency installation.

Compile the frontend assets:

```powershell
npm.cmd run build
```

On systems where PowerShell does not block npm scripts, the equivalent commands are:

```bash
npm ci
npm run build
```

### Step 8 — Create an Administrator Account

Execute:

```powershell
php artisan admin:create
```

Follow the interactive prompts to enter:

- Administrator name
- Administrator email address
- Administrator password
- Password confirmation

Use a unique administrator email address and a password containing at least 12 characters.

Administrator credentials are created locally and are not provided in the repository.

### Step 9 — Start the Application

Execute:

```powershell
php artisan serve
```

Open the following address in your browser:

http://127.0.0.1:8000

Keep the Laravel development server running while using the application.

---

## Application Pages

### Public Pages

| Page | URL | Purpose |
|---|---|---|
| Home | `/` | Displays the boarding house introduction and featured accommodations |
| About | `/about` | Provides information about the boarding house |
| Accommodations | `/accommodations` | Displays available accommodations, rental rates, and vacancies |
| Contact Us | `/contact` | Allows users to submit inquiries |
| Track Reservation | `/reservations/track` | Allows users to look up their reservation using a reference number |
| Reservation Form | `/accommodations/{accommodation}/reserve` | Allows students to submit reservation requests |
| Reservation Status | `/reservations/status/{reference}` | Displays the current reservation status |

The accommodation and reservation reference placeholders must be replaced with valid record identifiers.

### Administrative Pages

| Page | URL | Purpose |
|---|---|---|
| Administrator Login | `/admin/login` | Authenticates authorized administrators |
| Administrator Dashboard | `/admin` | Displays accommodation and reservation statistics |
| Manage Accommodations | `/admin/accommodations` | Lists accommodation records and management actions |
| Add Accommodation | `/admin/accommodations/create` | Creates a new accommodation |
| Edit Accommodation | `/admin/accommodations/{accommodation}/edit` | Updates an existing accommodation |
| Manage Reservations | `/admin/reservations` | Displays and filters reservation requests |
| Reservation Details | `/admin/reservations/{reservation}` | Reviews individual reservations and updates their statuses |

The administrative pages require an authorized administrator account.

The public header provides an Admin Login button when signed out and an Admin Dashboard button when signed in as an administrator.

## Student User Guide

1. Open the public website.
2. Navigate to the Accommodations page.
3. Browse, search, or filter accommodation records.
4. Select an accommodation with available vacancies.
5. Click Request Reservation.
6. Complete the required student information.
7. Submit the reservation request.
8. Save the generated reservation reference number.
9. Open Track Reservation to check the current status.

Students can also use the Contact Us page to submit inquiries.

## Administrator User Guide

1. Click Admin Login on the public website.
2. Enter the administrator credentials created during setup.
3. Review the dashboard statistics.
4. Open Accommodations to create, edit, or delete eligible records.
5. Open Reservations to review student requests.
6. Select an individual reservation to view its details.
7. Choose an allowed reservation status transition.
8. Confirm and submit the status update.
9. Verify the updated reservation status and accommodation availability.
10. Click Sign Out after completing administrative tasks.

## Reservation Business Rules

- A successful reservation request creates a Pending reservation.
- Each reservation request initially allocates one accommodation space.
- Reservation creation and vacancy deduction occur within a single database transaction.
- Accommodations with zero vacancies cannot accept additional reservations.
- Approving a pending reservation retains its allocated space.
- Rejecting or cancelling an eligible reservation restores one vacancy.
- Completing an approved reservation retains its allocated space.
- Rejected, Cancelled, and Completed reservations are final statuses.
- Repeated status submissions must not restore additional vacancies.
- Accommodations with existing reservation history cannot be deleted.
- Accommodation capacity cannot be reduced below the number of allocated spaces.

### Allowed Reservation Status Transitions

| Current Status | New Status | Vacancy Adjustment |
|---|---|---|
| Pending | Approved | No change |
| Pending | Rejected | Restore one vacancy |
| Pending | Cancelled | Restore one vacancy |
| Approved | Completed | No change |
| Approved | Cancelled | Restore one vacancy |

Submitting the same current status does not allocate or restore another space.

---

## Database Structure

The system uses Laravel migrations and Eloquent relationships.

### Main Database Tables

| Table | Purpose |
|---|---|
| `categories` | Stores accommodation categories |
| `accommodations` | Stores accommodation information, rental rates, capacity, and vacancies |
| `reservations` | Stores student reservation requests and statuses |
| `contact_messages` | Stores submitted inquiries |
| `users` | Stores user accounts and administrator authorization information |

Laravel also manages supporting framework tables through its migrations.

### Database Relationships

- A category has many accommodations.
- An accommodation belongs to a category.
- An accommodation has many reservations.
- A reservation belongs to an accommodation.

### Initial Catalog Data

The initial catalog contains:

- Five private rooms
- Five shared accommodations
- Two accommodation categories

The catalog is managed dynamically through the administrative interface.

---

## JSON Catalog Web Service

### Endpoint

```http
GET /api/catalog
```

Local URL:

http://127.0.0.1:8000/api/catalog

The endpoint returns accommodation data in JSON format without requiring administrator authentication.

### Example Response

The following is an abbreviated illustrative response:

```json
{
    "success": true,
    "total": 1,
    "data": [
        {
            "id": 1,
            "name": "Room 101",
            "category": "Private Room",
            "description": "Student accommodation in Mandaue City.",
            "rental_rate": "3500.00",
            "capacity": 1,
            "vacancies": 1,
            "rental_unit": "Per room",
            "available": true
        }
    ]
}
```

The actual response contains the current catalog records retrieved from the database.

The endpoint is read-only and does not expose student names, contact details, reservation references, or administrator credentials.

---

## Automated Testing

The project includes automated functional and regression tests covering:

- Administrator authentication and authorization
- Accommodation listing, search, and filtering
- Accommodation creation, editing, and deletion
- Server-side validation
- Reservation history protection
- Reservation status transitions
- Vacancy restoration
- Duplicate status update protection
- Database transaction rollback
- Last-vacancy protection
- JSON catalog structure and synchronization

### Configure the Isolated Testing Database

Create a separate database named:

```text
boarding_house_db_testing
```

For a fresh testing configuration, create `.env.testing` from the configured local environment file:

```powershell
Copy-Item .env .env.testing
```

Do not overwrite an existing testing configuration unnecessarily.

Set the application environment and database name in `.env.testing`:

```dotenv
APP_ENV=testing
DB_DATABASE=boarding_house_db_testing
```

Retain the appropriate local database credentials and application key.

The PHPUnit configuration is set to use the MySQL testing database.

Clear cached configuration:

```powershell
php artisan optimize:clear
```

Verify the testing connection:

```powershell
php artisan tinker --env=testing --execute="dump(app()->environment()); dump(DB::selectOne('SELECT DATABASE() AS db')->db);"
```

The expected output is:

```text
"testing"
"boarding_house_db_testing"
```

Do not run automated database tests if the connection points to the development database.

Apply testing database migrations:

```powershell
php artisan migrate --env=testing
```

Run the complete automated test suite:

```powershell
php artisan test
```

Run individual test suites:

```powershell
php artisan test --filter=MilestoneFiveTest
php artisan test --filter=ReservationTransactionTest
```

### Latest Verified Test Results

| Metric | Result |
|---|---|
| Tests passed | 49 |
| Assertions | 229 |
| Failed tests | 0 |
| Automated pass rate | 100% |

These results were recorded during Milestone 5 verification.

Additional simultaneous-request and standalone CSRF request tests were not independently performed.

---

## Security Features

- Administrator authentication and authorization
- Password hashing
- Protected administrative routes
- Session-based authentication
- CSRF protection for applicable web forms
- Server-side input validation
- Escaped Blade output
- Eloquent and parameterized database queries
- Database transactions and row locking
- Unique reservation reference numbers
- Restricted public reservation information
- Login and reservation lookup rate limiting
- Protection of private environment configuration files

The following files and directories must not be committed:

- `.env`
- `.env.testing`
- `vendor/`
- `node_modules/`
- Generated frontend build files
- Private credentials and application keys

The `.env.example` file is provided as a configuration template.

## Troubleshooting

### Database Connection Error

- Confirm that MySQL is running.
- Verify that the development database exists.
- Check the local database configuration in `.env`.
- Ensure the PHP PDO MySQL extension is enabled.
- Execute `php artisan optimize:clear`.

### Missing Application Key

For a fresh installation, execute:

```powershell
php artisan key:generate
```

### Missing PHP Dependencies

Execute:

```powershell
composer install
```

### PowerShell Blocks npm Scripts

Use the Windows command file instead:

```powershell
npm.cmd ci
npm.cmd run build
```

Changing the Windows execution policy is not necessary for this workaround.

### Missing Frontend Build Assets

Execute:

```powershell
npm.cmd ci
npm.cmd run build
```

### Cannot Access the Administrative Panel

- Verify that an administrator account has been created.
- Open `/admin/login`.
- Use the administrator credentials created on the local installation.

If no administrator account exists, execute:

```powershell
php artisan admin:create
```

### Automated Tests Use the Wrong Database

Verify `.env.testing` and `phpunit.xml`.

The automated database tests must use `boarding_house_db_testing`, not `boarding_house_db`.

---

## Current Scope and Limitations

The application is an academic project intended for local demonstration.

The current system does not include:

- Online payment processing
- Student account registration
- Automated email or SMS notifications
- Billing and financial management
- Automated reservation expiration
- Move-out and long-term occupancy management

Completed reservations retain their allocated accommodation spaces under the current reservation lifecycle.

These features are outside the implemented project scope.

## Project Milestones

| Milestone | Description |
|---|---|
| M1 | Project scenario and planning |
| M2 | Database design and Laravel setup |
| M3 | Public pages and features |
| M4 | Reservation transactions |
| M5 | Management pages and JSON web service |
| M6 | Final system and documentation |

## Repository

GitHub repository:

https://github.com/konradbungaos360-vivamax/ITELEC1-BraBunBon

The repository contains the project source code, database migrations, seeders, automated tests, and setup documentation.

## Academic Purpose

This system was developed by Group BraBunBon in fulfillment of the IT-ELEC 1 final project requirements.

BraBunBon Boarding House is a fictional organization created for academic purposes.
