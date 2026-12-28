# Comment Manager (Laravel)

A CRUD app to manage comment records.

## Features
- Create, list, edit and delete records
- Fields: author, message, rating
- CSRF protection and escaped output

## Setup
Requires PHP 8.2+ and Composer. These are the app files to copy into a fresh Laravel install.

```bash
composer create-project laravel/laravel comment-app
cp -r app database resources routes comment-app/
cd comment-app
php artisan migrate
php artisan serve
```

## AI note
AI tools were used to help write the code in this project.
