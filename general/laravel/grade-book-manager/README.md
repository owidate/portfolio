# Grade Book Manager (Laravel)

A CRUD app to manage grade book records.

## Features
- Create, list, edit and delete records
- Fields: student, subject, score
- CSRF protection and escaped output

## Setup
Requires PHP 8.2+ and Composer. These are the app files to copy into a fresh Laravel install.

```bash
composer create-project laravel/laravel grade_book-app
cp -r app database resources routes grade_book-app/
cd grade_book-app
php artisan migrate
php artisan serve
```

## AI note
AI tools were used to help write the code in this project.
