# Leave Request Manager (Laravel)

A CRUD app to manage leave request records.

## Features
- Create, list, edit and delete records
- Fields: employee, reason, from_date
- CSRF protection and escaped output

## Setup
Requires PHP 8.2+ and Composer. These are the app files to copy into a fresh Laravel install.

```bash
composer create-project laravel/laravel leave_request-app
cp -r app database resources routes leave_request-app/
cd leave_request-app
php artisan migrate
php artisan serve
```

## AI note
AI tools were used to help write the code in this project.
