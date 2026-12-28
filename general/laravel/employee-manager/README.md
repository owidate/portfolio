# Employee Manager (Laravel)

A CRUD app to manage employee records.

## Features
- Create, list, edit and delete records
- Fields: name, position, salary
- CSRF protection and escaped output

## Setup
Requires PHP 8.2+ and Composer. These are the app files to copy into a fresh Laravel install.

```bash
composer create-project laravel/laravel employee-app
cp -r app database resources routes employee-app/
cd employee-app
php artisan migrate
php artisan serve
```

## AI note
AI tools were used to help write the code in this project.
