# mm24blog

A Laravel 13 blog application using PHP 8.3+, SQLite, Vite, Tailwind CSS 4 and daisyUI.

## Requirements

- PHP 8.3 or newer with the extensions required by Laravel (including Ctype, cURL, DOM, Fileinfo, Filter, Hash, Mbstring, OpenSSL, PCRE, PDO, Session, Tokenizer and XML).
- Composer 2.
- Node.js and npm (the project scripts use npm; Bun is not required).
- Git.

On Windows, PHP and Composer can be installed with the official installers; on macOS and Linux use your package manager or the official PHP/Composer instructions. Check that `php -v`, `composer -V`, `node -v` and `npm -v` work before continuing.

## Installation

1. Clone the repository and enter the project directory:

   ```sh
   git clone https://github.com/ogmyste/mm24blog.git
   cd mm24blog
   ```

2. Install PHP dependencies:

   ```sh
   composer install
   ```

3. Create the local environment file and generate the application key:

   ```sh
   cp .env.example .env
   php artisan key:generate
   ```

   On Windows Command Prompt, use `copy .env.example .env` instead of `cp`. The example configuration uses SQLite. Create the database file if it does not exist:

   ```sh
   touch database/database.sqlite
   ```

   On Windows Command Prompt, use `type nul > database\database.sqlite`. Keep your local `.env` private; it is ignored by Git.

4. Install JavaScript dependencies and build the assets:

   ```sh
   npm install
   npm run build
   ```

5. Create the database tables:

   ```sh
   php artisan migrate
   ```

   Confirm the migration prompt for the local SQLite database.

## Run locally

Start Laravel and the Vite development server together:

```sh
composer run dev
```

Open the local address printed by Artisan (typically http://localhost:8000). Stop the processes with Ctrl+C.

To run just one server, use `php artisan serve` for Laravel or `npm run dev` for Vite.

## Useful commands

- `php artisan migrate` — apply database migrations.
- `npm run build` — build production frontend assets.
- `composer run dev` — run the application and Vite during development.
- `php artisan test` — run the project test suite.

## Troubleshooting

- If Composer reports a missing PHP extension, enable it in the active `php.ini` and restart the terminal.
- If the application cannot open SQLite, make sure `database/database.sqlite` exists and the PHP PDO SQLite extension is enabled.
- If frontend assets are missing, run `npm install` and `npm run build` again.
