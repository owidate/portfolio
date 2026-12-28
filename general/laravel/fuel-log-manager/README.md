# Fuel Log Manager (Laravel)

A CRUD app to manage fuel log records.

## Features
- Create, list, edit and delete records
- Fields: plate, liters, filled_on
- CSRF protection and escaped output

## Setup
Requires PHP 8.2+ and Composer. These are the app files to copy into a fresh Laravel install.

```bash
composer create-project laravel/laravel fuel_log-app
cp -r app database resources routes fuel_log-app/
cd fuel_log-app
php artisan migrate
php artisan serve
```

## AI note
AI tools were used to help write the code in this project.
