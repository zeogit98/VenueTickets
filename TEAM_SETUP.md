# VenueTickets Team Setup

This zip contains the full Laravel project source code for both the backend and frontend. It intentionally does not include local dependency folders such as `vendor` and `node_modules`, because those folders are large and should be rebuilt on each laptop with Composer and npm.

## What Is Included

- Laravel backend code in `app`, `routes`, `config`, `database`, and `tests`.
- Frontend Blade views, CSS, JavaScript, and Vite setup in `resources`, `public`, `package.json`, and `vite.config.js`.
- Database migrations and seeders for demo data.
- `composer.lock` and `package.json` so everyone installs the same PHP and frontend dependencies.
- Documentation files: `README.md`, `SSL_SETUP.md`, `CHANGELOG.md`, and this setup guide.
- `DISCUSSION_FILE_GUIDE.md`, which maps the important files to the features you can explain in discussion.

## What Is Not Included

- `.env`, because it is a local machine configuration file.
- `vendor`, because it is recreated by `composer install`.
- `node_modules`, because it is recreated by `npm install`.
- `database/database.sqlite`, because each teammate should create their own local database.
- Runtime caches and logs.

## Requirements

Install these before starting:

- PHP 8.2 or newer.
- Composer 2.x.
- Node.js 20 or newer with npm.
- SQLite support enabled in PHP.

If you use XAMPP on Windows, make sure Composer uses the XAMPP PHP version and that the SQLite extensions are enabled in `php.ini`.

## First-Time Setup

Open a terminal inside the unzipped project folder.

### Windows PowerShell

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
New-Item -ItemType File -Path database\database.sqlite -Force
php artisan migrate:fresh --seed
php artisan storage:link
npm install
npm run build
php artisan serve
```

Open the app:

```text
http://127.0.0.1:8000
```

### macOS or Linux

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate:fresh --seed
php artisan storage:link
npm install
npm run build
php artisan serve
```

Open the app:

```text
http://127.0.0.1:8000
```

## Demo Accounts

Admin account:

```text
Email: admin@venuetickets.com
Password: password
```

Normal user account:

```text
Email: buyer@venuetickets.com
Password: password
```

Admin dashboard:

```text
http://127.0.0.1:8000/admin
```

## Development Mode

For active frontend development, run Laravel and Vite in two separate terminals:

```bash
php artisan serve
```

```bash
npm run dev
```

Then open:

```text
http://127.0.0.1:8000
```

## Run Tests

```bash
php artisan test
```

The tests include access-control and security checks for admin-only pages, user permissions, SQL-injection-style search input, and XSS-style search input.

## Useful Feature Checks

- Visit `/register` and create a user.
- Visit `/login` and sign in with the demo accounts.
- Log in as admin and open `/admin`.
- Log in as the normal user and manually open `/admin`; it should return 403.
- Visit `/products` and test product search.
- As admin, visit `/admin/products` and `/admin/users`.
- Buy or open a ticket from My Tickets, then use View QR Code to show the scannable verification code.
- Open the footer links for Trending Artists, Help Center, Ticket Protection, Terms, Privacy, and Cookies.
- Use forgot password with `MAIL_MAILER=log`; reset links are written to `storage/logs/laravel.log`.

## Troubleshooting

If Composer fails, confirm PHP is available:

```bash
php -v
composer --version
```

If migrations fail with SQLite errors, confirm `database/database.sqlite` exists and PHP has SQLite enabled.

If styles or scripts look missing, run:

```bash
npm install
npm run build
```

If cached config causes strange behavior, run:

```bash
php artisan optimize:clear
```
