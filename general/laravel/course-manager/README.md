# Course Manager (Laravel)

A CRUD app to manage course records.

## Features
- Create, list, edit and delete records
- Fields: title, teacher, hours
- CSRF protection and escaped output

## Setup
Requires PHP 8.2+ and Composer. These are the app files to copy into a fresh Laravel install.

```bash
composer create-project laravel/laravel course-app
cp -r app database resources routes course-app/
cd course-app
php artisan migrate
php artisan serve
```

## AI note
AI tools were used to help write the code in this project.
