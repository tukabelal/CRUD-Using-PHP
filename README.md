# University CRUD System

A PHP and MySQL records system with CRUD pages for six areas: students, doctors, departments, courses, employees, and admins.

## Features

- List, add, edit, and delete pages for each area
- Server-side validation on add and edit forms
- Shared header, navigation, and footer
- Search that routes to the selected records list

## Built with

- PHP with `mysqli`
- MySQL
- Bootstrap 5
- HTML and CSS

## Run locally

1. Put this folder anywhere under your local web server's document root. The folder name can be different; includes and navigation links are based on the app location.
2. Copy `config.example.php` to `config.php` and enter your local database connection settings. `config.php` is ignored by Git and should not be committed.
3. Create the database and tables the pages expect. The database schema is not included in this repository.
4. Open the app's `index.php` through your local PHP server.

## Next steps

- Use prepared statements instead of building queries with string interpolation.
- Add a login screen so the admin pages are not open to anyone who finds the URL.
