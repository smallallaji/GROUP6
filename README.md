# TeamBoard

TeamBoard is a Laravel internal announcement system with an employee directory and document sharing.

## Features

- Laravel Breeze authentication
- Employee directory with search and profiles
- Role-based announcements for employees, managers, and administrators
- Document upload, download, and deletion
- PostgreSQL-ready migrations and SQLite local fallback
- Seeded administrator, manager, and employee accounts

## Requirements

- PHP 8.3 or newer with `pdo_pgsql`, `mbstring`, `openssl`, `curl`, `fileinfo`, and `zip`
- Composer
- Node.js and npm
- PostgreSQL 19 for production-like setup

## Local setup

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan storage:link
npm run build
php artisan serve
```

Open `http://127.0.0.1:8000`.

## PostgreSQL setup

Create a database and application user, then set these values in `.env`:

```dotenv
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=teamboard
DB_USERNAME=teamboard
DB_PASSWORD=your-local-password
```

Then run:

```bash
php artisan migrate:fresh --seed
```

Do not commit `.env`, database passwords, GitHub PATs, or uploaded files.

## Seeded accounts

All seeded accounts use the password `password`:

- `admin@teamboard.local` - administrator
- `manager@teamboard.local` - manager
- `employee@teamboard.local` - employee

Change these credentials before deployment.

## Validation

```bash
php artisan migrate:fresh --seed
php artisan test
npm run build
```

## Team

Repository: https://github.com/smallallaji/GROUP6

Team lead: `smallallaji`
Collaborators: `NikongMonikang`, `Ndipeloh`
