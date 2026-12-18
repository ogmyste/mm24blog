# mm24blog

Laravel 13 blog using PHP 8.3+, SQLite, Vite, Tailwind CSS 4 and daisyUI.

## Requirements

- Git: install it from [git-scm.com/downloads](https://git-scm.com/downloads).
- Visual Studio Code: install it from [code.visualstudio.com/download](https://code.visualstudio.com/download).
- PHP 8.3 or newer and Composer 2: install PHP for your operating system from [php.net](https://www.php.net/downloads.php), then install Composer from [getcomposer.org/download](https://getcomposer.org/download/). Windows users can use the official Composer installer.
- Node.js with npm: install the current LTS version from [nodejs.org](https://nodejs.org/en/download/). This project’s Composer setup/build scripts invoke npm.
- Bun: follow the official [Bun installation guide](https://bun.sh/docs/installation).

Verify the tools in a new terminal:

```sh
git --version
php -v
composer -V
node -v
npm -v
bun --version
```

## Enable PHP extensions

Laravel requires Ctype, cURL, DOM, Fileinfo, Filter, Hash, Mbstring, OpenSSL, PCRE, PDO, Session, Tokenizer and XML. This project also uses SQLite, so PHP needs the PDO SQLite extension.

Find the active configuration file with:

```sh
php --ini
```

Open the reported `Loaded Configuration File` in a text editor. If a required extension line starts with a semicolon, remove the semicolon to enable it (for example, `extension=curl`, `extension=mbstring` or `extension=pdo_sqlite`). On Windows, make sure `extension_dir` points to the PHP `ext` folder. Some extensions are built into PHP and do not have a separate line. If an extension is missing from the PHP installation, install the matching extension package for your PHP version and operating system. Restart the terminal after changing PHP configuration.

## Clone and install

1. Clone this repository and enter its folder:

   ```sh
   git clone https://github.com/ogmyste/mm24blog.git
   cd mm24blog
   ```

2. Install PHP dependencies:

   ```sh
   composer install
   ```

3. Create the local environment file and generate the app key:

   ```sh
   cp .env.example .env
   php artisan key:generate
   ```

   On Windows Command Prompt, use `copy .env.example .env` instead of `cp`.

4. The example configuration uses SQLite. Create the database file if it does not exist:

   ```sh
   touch database/database.sqlite
   ```

   In Windows PowerShell, use:

   ```powershell
   New-Item -ItemType File -Force database/database.sqlite
   ```

   Keep your local `.env` file private; it is ignored by Git.

5. Install the JavaScript packages with Bun, as used in the course:

   ```sh
   bun install
   ```

   The project’s Composer setup script also invokes npm, so install the same packages for its Vite commands:

   ```sh
   npm install
   npm run build
   ```

6. Create the database tables and public storage link:

   ```sh
   php artisan migrate
   php artisan storage:link
   ```

   Confirm the migration prompt for the local SQLite database. If you use MySQL or PostgreSQL instead, create the database and update the `DB_*` values in `.env` first.

## Run locally

Start Laravel and the Vite development process together:

```sh
composer run dev
```

Open the local address printed in the terminal (usually http://localhost:8000). Stop the processes with Ctrl+C.

## Useful commands

- `php artisan migrate` — apply database migrations.
- `npm run build` — build frontend assets for production.
- `composer run dev` — run Laravel and Vite during development.
- `php artisan test` — run the application tests.
