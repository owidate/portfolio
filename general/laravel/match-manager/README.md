# Match Manager (Laravel)

A CRUD app to manage match records.

## Features
- Create, list, edit and delete records
- Fields: home, away, played_on
- CSRF protection and escaped output

## Setup
Requires PHP 8.2+ and Composer. These are the app files to copy into a fresh Laravel install.

```bash
composer create-project laravel/laravel match-app
cp -r app database resources routes match-app/
cd match-app
php artisan migrate
php artisan serve
```

## AI note
AI tools were used to help write the code in this project.
