Student Management System (PHP + MySQL)

Overview:
- A modern, responsive Student Management System built with PHP (PDO), MySQL, Bootstrap 5, and vanilla JavaScript.
- Features: authentication (admin and student), student and course CRUD, enrollments, attendance, grades, and simple reports.

How to Run (Quick):
1) Import `database/schema.sql` into MySQL (use phpMyAdmin).
2) Update DB credentials in `config/config.php`.
3) Start a PHP dev server: `php -S 127.0.0.1:8000 -t public`.
4) Seed admin user: visit `http://127.0.0.1:8000/util/seed_admin.php`.
5) Open `http://127.0.0.1:8000/pages/login.php` to log in.

