# University CRUD System

A records system for a university, built with PHP, MySQL and Bootstrap. Six areas of the system each have a full set of pages: list, add, edit and delete.

## What is in it

- Six modules: students, doctors, departments, courses, employees, admins
- Add, edit, list and delete pages for every module
- Server side validation on add and edit: required fields, age must be a positive number, a doctor must be selected
- Shared layout with navbar, header and footer
- A search page that filters records

## Built with

- PHP with `mysqli`
- MySQL
- Bootstrap 5
- HTML and CSS

## Run it locally

1. Copy the folder into your server root: `htdocs` in XAMPP, `www` in WAMP. Keep the folder name `NTI Internship/Session1`, because the include paths and links point there.
2. Create a MySQL database with the tables the code expects. The schema export is not in the repo yet.
3. Set your database name, user and password in `conn.php`.
4. Open `http://localhost/NTI%20Internship/Session1/index.php`.

## What I would do next

- Use prepared statements instead of building queries with string interpolation.
- Move the database credentials into a config file that is not committed.
- Replace the hardcoded folder path with a config value, so the project runs from any folder.
- Add a login screen, so the admin pages are not open to anyone who finds the URL.
