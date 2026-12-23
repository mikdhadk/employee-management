# Employee Management

A Laravel application for managing employees and departments behind authenticated access.

## Tech Stack

- **Backend:** PHP 8.3+, Laravel 13
- **Frontend:** Blade, Tailwind CSS v4, Vite

## Features

- Session-based login (`/login`)
- Employee management (list, create, edit, delete)
- Department management (list, create)

## Getting Started

### Quick Setup

```bash
composer run setup
```

This installs PHP dependencies, creates `.env` if missing, generates the app key, runs migrations, installs npm packages, and builds frontend assets.

### Manual Setup

1. Install dependencies:
   ```bash
   composer install
   npm install
   ```
2. Configure environment:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
3. Run database migrations:
   ```bash
   php artisan migrate
   ```
4. Build frontend assets:
   ```bash
   npm run build
   ```

## Seeding the Admin User (`AdminSeeder`)

`AdminSeeder` (`database/seeders/AdminSeeder.php`) creates the admin account used to log in to the application. It is **not** called automatically by `DatabaseSeeder`, so you must run it explicitly:

```bash
php artisan db:seed --class=AdminSeeder
```

Default credentials created by `AdminSeeder`:

| Field    | Value            |
| -------- | ---------------- |
| Name     | `Admin User`     |
| Email    | `admin@mail.com` |
| Password | `password`       |



## Development

Start the development server (or run Vite separately):

```bash
composer run dev
```

## Testing

```bash
php artisan test
```
