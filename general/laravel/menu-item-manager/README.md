# Menu Item Manager (Laravel)

A CRUD app to manage menu item records.

## Features
- Create, list, edit and delete records
- Fields: name, category, price
- CSRF protection and escaped output

## Setup
Requires PHP 8.2+ and Composer. These are the app files to copy into a fresh Laravel install.

```bash
composer create-project laravel/laravel menu_item-app
cp -r app database resources routes menu_item-app/
cd menu_item-app
php artisan migrate
php artisan serve
```

## AI note
AI tools were used to help write the code in this project.
