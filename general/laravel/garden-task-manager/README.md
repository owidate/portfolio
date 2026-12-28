# Garden Task Manager (Laravel)

A CRUD app to manage garden task records.

## Features
- Create, list, edit and delete records
- Fields: title, season, due_date
- CSRF protection and escaped output

## Setup
Requires PHP 8.2+ and Composer. These are the app files to copy into a fresh Laravel install.

```bash
composer create-project laravel/laravel garden_task-app
cp -r app database resources routes garden_task-app/
cd garden_task-app
php artisan migrate
php artisan serve
```

## AI note
AI tools were used to help write the code in this project.
