# Practice Portal

A PHP authentication project with separate administrator and user dashboards.

## Features

- User registration and login
- Password hashing and verification
- Role-based admin and user dashboards
- Recent account statistics
- Protected PHP sessions
- Responsive dashboard interface

## Requirements

- PHP 8+
- MySQL or MariaDB
- Apache or another PHP-capable web server

## Local Setup

1. Place the project inside your XAMPP `htdocs` directory.
2. Create a MySQL database named `my_database`.
3. Create a `users` table with `id`, `name`, `email`, `password`, `role`, and `created_at` columns.
4. Update `config.php` with your database credentials.
5. Open `http://localhost/practice/` in a browser.
