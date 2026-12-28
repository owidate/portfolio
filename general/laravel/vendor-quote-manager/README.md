# Vendor Quote Manager (Laravel)

A CRUD app to manage vendor quote records.

## Features
- Create, list, edit and delete records
- Fields: vendor, item, price
- CSRF protection and escaped output

## Setup
Requires PHP 8.2+ and Composer. These are the app files to copy into a fresh Laravel install.

```bash
composer create-project laravel/laravel vendor_quote-app
cp -r app database resources routes vendor_quote-app/
cd vendor_quote-app
php artisan migrate
php artisan serve
```

## AI note
AI tools were used to help write the code in this project.
