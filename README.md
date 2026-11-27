# SDU Staff Training and Management System

Laravel backend for the SDU-STMS project. The project is set up as one Laravel application: backend routes and data live alongside the Blade frontend.

## Requirements

- PHP 8.3 or newer
- Composer
- PostgreSQL for application data
- Node.js and npm for building frontend assets

This project was created with Laravel 13, which requires PHP 8.3 or newer.

## Run locally on Windows

1. Install PHP, Composer, PostgreSQL, and Node.js.
2. Enable the `pdo_pgsql` PHP extension in the `php.ini` used by the terminal. Confirm it is loaded with `php -m`.
3. Create a PostgreSQL database named `sdu_stms`.
4. Copy `.env.example` to `.env` if `.env` does not already exist. Set the database host, username, and password in `.env`.
5. Run:

   ```powershell
   composer install
   php artisan key:generate
   php artisan migrate
   npm install
   npm run build
   php artisan serve
   ```

Open the local address printed by `php artisan serve`.

## Where to work

- Backend routes: `routes/web.php`
- Controllers and models: `app/Http/Controllers` and `app/Models`
- Database changes: `database/migrations`
- Blade pages: `resources/views`
- Frontend assets: `resources/css` and `resources/js`

Coordinate changes to `resources/views`, `resources/css`, and `resources/js` with Dorothy. Do not commit `.env` or share its secrets; use deployment environment variables for hosted services.

## Current status

Laravel is installed and the starter test suite passes. The project has not yet been connected to a hosted PostgreSQL database or Cloudinary, and the SDU-specific data tables and features still need to be implemented.

Run the starter tests with:

```powershell
php artisan test
```
