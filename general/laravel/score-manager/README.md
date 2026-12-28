# Score Manager (Laravel)

A CRUD app to manage score records.

## Features
- Create, list, edit and delete records
- Fields: player, points, scored_on
- CSRF protection and escaped output

## Setup
Requires PHP 8.2+ and Composer. These are the app files to copy into a fresh Laravel install.

```bash
composer create-project laravel/laravel score-app
cp -r app database resources routes score-app/
cd score-app
php artisan migrate
php artisan serve
```

## AI note
AI tools were used to help write the code in this project.
