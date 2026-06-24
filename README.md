# Student Management System (PHP + MySQL)

A beginner-friendly Student Management System built with PHP, MySQL, HTML, CSS, and Bootstrap 5.

## Features

- User registration, login, logout
- Session-based authentication (protects all student pages)
- Add, view, edit, delete student records
- Search students by name, email, or department
- Responsive Bootstrap 5 UI
- MySQL with **prepared statements** (SQL-injection safe)
- Passwords stored with `password_hash()` (bcrypt)

## Folder Structure

```
student-management-system/
├── config/
│   └── db.php              # Database connection (PDO)
├── includes/
│   ├── header.php          # Top navbar + HTML head
│   ├── footer.php          # Footer + closing tags
│   └── auth.php            # Session guard for protected pages
├── css/
│   └── style.css           # Small custom styles on top of Bootstrap
├── sql/
│   └── schema.sql          # Database + tables
├── index.php               # Redirects to login or dashboard
├── register.php            # User registration
├── login.php               # User login
├── logout.php              # Destroys session
├── dashboard.php           # List + search students
├── add_student.php         # Add a new student
├── edit_student.php        # Edit existing student
└── delete_student.php      # Delete student (POST only)
```

## Installation (XAMPP / WAMP / LAMP)

1. Copy the `student-management-system/` folder into your web root
   (e.g. `htdocs/` for XAMPP).
2. Start **Apache** and **MySQL** from the XAMPP control panel.
3. Open phpMyAdmin (`http://localhost/phpmyadmin`) and run the SQL in
   `sql/schema.sql` to create the database and tables.
4. If your MySQL root password is not empty, edit `config/db.php` and update
   `DB_USER` / `DB_PASS`.
5. Visit `http://localhost/student-management-system/` in your browser.
6. Click **Register** to create your first account, then log in.

## Database Schema

See `sql/schema.sql`. Two tables:

- `users` — application users (id, username, email, password hash, created_at)
- `students` — student records (student_id, full_name, email, phone, gender,
  department, registration_date)

## Security Notes

- All SQL uses **PDO prepared statements** with bound parameters.
- Passwords are hashed with `password_hash(PASSWORD_DEFAULT)` and verified
  with `password_verify()`.
- All output is escaped with `htmlspecialchars()` to prevent XSS.
- Delete is POST-only and protected by a CSRF token.
- `auth.php` redirects unauthenticated users to `login.php`.

## Requirements

- PHP 7.4+ (works on 8.x)
- MySQL 5.7+ / MariaDB 10+
- PDO MySQL extension enabled (default on XAMPP)
