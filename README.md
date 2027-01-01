# University Library (BiblioUniv)

A web application for browsing, reserving and managing the books of a university library.

## Group members

| Last name | First name | Group |
|-----------|------------|-------|
| Boutine | Mohamed |1|
| Belhay | Louey |1|
| Meziri | sami |1|

## Features

### Visitor
- Home page with an introduction, opening hours and the 6 most recently added books
- Catalogue with book cards, live search (title, author or ISBN), filters and pagination (9 books per page)
- Book details page
- Student registration with client and server validation, and an AJAX check for emails and student ID numbers already in use
- Login and logout with PHP sessions and redirection by role
- Contact form sent with AJAX and saved in the database

### Student
- Dashboard with current loans, pending reservations and overdue items
- Book reservation (maximum of 3 active loans and reservations, no duplicates, blocked while a loan is overdue)
- Cancellation of pending reservations
- Current loans (overdue ones in red) and loan history
- Profile editing and password change

### Administrator
- Dashboard with totals and a chart of loans by category
- Category management (add, view, edit, delete)
- Book management with cover upload (JPG or PNG, 2 MB maximum) and AJAX deletion
- Student list, search, activation and deactivation
- Approval and rejection of reservations
- Loans of 14 days, returns and the list of overdue loans
- Contact messages

### Bonus
- Light and dark mode, remembered by the browser
- Book reviews and ratings (1 to 5 stars)

## Technologies

- HTML5 and custom CSS3
- JavaScript, jQuery and AJAX
- Chart.js
- PHP with PDO
- MySQL / MariaDB

## Installation

### Requirements
- PHP 8.0 or later with the `pdo_mysql` and `mbstring` extensions
- MySQL or MariaDB

### 1. Import the database
From the project folder, run these in order (use `mariadb` instead of `mysql` if needed):

```bash
mysql -u root -p < database/database.sql
```

You can also import the same file with phpMyAdmin or MySQL Workbench.


### 2. Configure `shared/config.php`
Set the values to match your database server:

```php
define("DB_HOST", "localhost");
define("DB_NAME", "BiblioUniv");
define("DB_USER", "root");
define("DB_PASS", "");
```

### 3. Allow cover uploads
The web server must be able to write to `assets/covers`.

### 4. Run the site
From the project folder:

```bash
php -S localhost:8000
```

Then open <http://localhost:8000>. You can also place the project in your web server's folder (for example `htdocs` with XAMPP).

## Test accounts

All test accounts use the password `test1234`.

| Role | Email | Note |
|------|-------|------|
| Administrator | karim.benali@example.com | |
| Student | amina.bouzid@example.com | Has a current loan (with demo data) |
| Student | yacine.haddad@example.com | Has an overdue loan (with demo data) |
| Student | rayan.saidi@example.com | Deactivated account |

## Video demonstration

YouTube link: [BiblioUniv](https://youtu.be/swsiCIZKUUY?si=L1ZMdBfSrbRnHyiB)
