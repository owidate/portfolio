# Medicine Stock Manager (Laravel)

A CRUD app to manage medicine stock records.

## Features
- Create, list, edit and delete records
- Fields: name, quantity, expires_on
- CSRF protection and escaped output

## Setup
Requires PHP 8.2+ and Composer. These are the app files to copy into a fresh Laravel install.

```bash
composer create-project laravel/laravel medicine_stock-app
cp -r app database resources routes medicine_stock-app/
cd medicine_stock-app
php artisan migrate
php artisan serve
```

## AI note
AI tools were used to help write the code in this project.
