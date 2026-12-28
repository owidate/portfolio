# Meal Manager (Laravel)

A CRUD app to manage meal records.

## Features
- Create, list, edit and delete records
- Fields: name, calories, eaten_on
- CSRF protection and escaped output

## Setup
Requires PHP 8.2+ and Composer. These are the app files to copy into a fresh Laravel install.

```bash
composer create-project laravel/laravel meal-app
cp -r app database resources routes meal-app/
cd meal-app
php artisan migrate
php artisan serve
```

## AI note
AI tools were used to help write the code in this project.
