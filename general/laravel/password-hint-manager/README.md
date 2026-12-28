# Password Hint Manager (Laravel)

A CRUD app to manage password hint records.

## Features
- Create, list, edit and delete records
- Fields: site, username, hint
- CSRF protection and escaped output

## Setup
Requires PHP 8.2+ and Composer. These are the app files to copy into a fresh Laravel install.

```bash
composer create-project laravel/laravel password_hint-app
cp -r app database resources routes password_hint-app/
cd password_hint-app
php artisan migrate
php artisan serve
```

## AI note
AI tools were used to help write the code in this project.
