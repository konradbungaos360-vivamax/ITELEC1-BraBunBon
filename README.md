# Boarding House Management System

## Group Name: BraBunBon

### Members and Roles
ge
| Member | Role |
|---|---|
| Branzuela, Jim Louise P. | Frontend and Blade Developer |
| Bungaos, Frederic Konrad D. | Project Lead and Integrator, QA and Documentation |
| Bonganciso, Gian Lloyd B. | Database and Backend Developer |

## Project Description

The Boarding House Management System is a web-based application designed to streamline accommodation and reservation management for a fictional student boarding house in Mandaue City, offering private rooms and shared bed spaces.

The system allows students to browse available accommodations, view rental rates and vacancies, submit reservation requests, and track their reservation status. It also provides the boarding house owner with a centralized platform to manage accommodation listings, monitor occupancy, and process reservations, reducing manual record-keeping and improving operational efficiency.

## Technology Stack

- PHP 8.2 or higher
- Laravel 12
- MySQL / MariaDB
- Laravel Blade
- HTML, CSS, and JavaScript
- XAMPP
- Composer
- Node.js and npm
- Git and GitHub

## Installation and Setup

### 1. Clone the repository

```bash
git clone https://github.com/konradbungaos360-vivamax/ITELEC1-BraBunBon.git
cd ITELEC1-BraBunBon
```

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Create the environment file

For Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

### 4. Generate the application key

```bash
php artisan key:generate
```

### 5. Create the database

Start Apache and MySQL in the XAMPP Control Panel.

Open phpMyAdmin:

http://localhost/phpmyadmin

Create a database named:

boarding_house_db

### 6. Configure the environment variables

Update the database configuration in the .env file:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=boarding_house_db
DB_USERNAME=root
DB_PASSWORD=
```

Adjust the database username, password, and port according
to your local configuration.

Never commit the .env file to GitHub.

### 7. Clear the configuration cache

```bash
php artisan config:clear
```

### 8. Run migrations and seeders

```bash
php artisan migrate --seed
```

For a fresh local development database, the following
command may also be used:

```bash
php artisan migrate:fresh --seed
```

Warning: This command deletes all existing tables and
records before recreating the database.

### 9. Install frontend dependencies

For Windows PowerShell:

```powershell
npm.cmd install
npm.cmd run build
```

### 10. Start the Laravel development server

```bash
php artisan serve
```

Open the application in your browser:

http://127.0.0.1:8000

## Database Structure

| Table | Description |
|---|---|
| categories | Stores accommodation categories |
| accommodations | Stores rooms, rental rates, capacity, and vacancies |
| reservations | Stores student reservation requests |
| contact_messages | Stores inquiries submitted by visitors |

## Database Relationships

- One category has many accommodations.
- Each accommodation belongs to one category.
- One accommodation has many reservations.
- Each reservation belongs to one accommodation.
- Contact messages are standalone records.

## Seeded Data

The database seeders generate:

- 2 accommodation categories
- 5 private rooms
- 5 shared rooms
- 10 accommodation catalog records
- 21 total rentable spaces
- 21 initial vacancies

## Planned System Features

- Home and About pages
- Accommodation catalog
- Search and category filtering
- Contact Us form
- Student reservation requests
- Reservation status tracking
- Accommodation management
- Reservation status management
- JSON catalog API endpoint
- Session-based reservation reference tracking

## Milestone 2

- Laravel project initialization
- MySQL database configuration
- Database migrations
- Eloquent models
- One-to-many relationships
- Database seeders
- Entity Relationship Diagram
- Project setup documentation

## Repository

https://github.com/konradbungaos360-vivamax/ITELEC1-BraBunBon
