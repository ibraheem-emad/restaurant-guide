# Restaurant Guide

A PHP and MySQL website (in Arabic) for finding restaurants.

## Requirements

- XAMPP with PHP 8 or newer

## Run it on your computer

1. Put the project in `C:\xampp\htdocs\repo` (any folder name works).
2. go to `config/config.php` and enter your database info.
3. Start Apache and MySQL in the XAMPP Control Panel.
4. Open phpMyAdmin (`http://localhost/phpmyadmin`), go to the SQL tab, and run `docs/sql_schema.txt`, then `docs/sql_seeding.txt`.
5. Open `http://localhost/repo/public/`.

Running `sql_schema.txt` again deletes the whole database and starts fresh.

## Test accounts

| Role  | Email            | Password |
|-------|------------------|----------|
| Admin | admin@guide.test | admin    |
| Owner | owner@guide.test | 12345678 |
| User  | sara@guide.test  | 12345678 |
| User  | ahmad@guide.test | 12345678 |

## Folders

- `public/`: the only folder the browser opens. `index.php` decides which page to show.
- `app/`: controllers, models, views and helper functions.
- `config/`: database settings, schema and seeding data.
- `docs/`: the SQL for the tables and the test data.
- `tests/`: run `C:\xampp\php\php.exe tests\open_now_test.php` to test the "open now" logic.
  Run `C:\xampp\php\php.exe tests\choose_test.php` to test the "help me choose" score.