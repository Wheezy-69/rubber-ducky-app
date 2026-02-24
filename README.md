# RubberDucky

A small Laravel app for logging “Rubber Ducky” debugging sessions: write down the problem, notes, difficulty, and time spent, so you can revisit what you learned.

## Features

- **Authentication**
  - **Sign up** (`/register`)
  - **Log in** (`/login`)
  - **Log out** (POST `/logout`)
- **Rubber Ducky entries**
  - **List entries** (home page `/`)
  - **Create entry** (protected)
  - **View entry details** (protected)
  - Fields: **title**, **description**, **difficulty** (Low/Medium/High), **time spent** (minutes)
- **UI**
  - Tailwind (via Vite) with a custom “Rubber Ducky” theme and dark styling

## Tech stack

- **Laravel** 12 (PHP ^8.2)
- **Auth**: Laravel session auth (Eloquent `users` table)
- **Database**: SQLite by default (`DB_CONNECTION=sqlite`)
- **Frontend**: Vite + Tailwind CSS v4

## Getting started (fresh machine)

### Prerequisites

- **PHP 8.2+**
- **Composer**
- **Node.js + npm**

### Setup

Clone the repo and install dependencies:

```bash
git clone <your-repo-url>
cd rubberducky

composer install
npm install
```

Create your environment file and app key:

```bash
cp .env.example .env
php artisan key:generate
```

SQLite database (default):

- Ensure the SQLite file exists:

```bash
touch database/database.sqlite
```

- Run migrations:

```bash
php artisan migrate
```

### Run the app (development)

In one terminal, run Laravel + queue + Vite together:

```bash
composer run dev
```

Or run them separately:

```bash
# terminal 1
php artisan serve

# terminal 2
npm run dev
```

Then open:

- **App**: `http://localhost:8000`
- **Register**: `http://localhost:8000/register`
- **Login**: `http://localhost:8000/login`

## Notes

- **Protected routes**: creating and viewing entry details require login.
- **Default DB/Session/Cache**: this project’s `.env.example` is configured for **SQLite** and uses **database** drivers for session/cache/queue, so migrations are required.

## Tests

```bash
composer test
```

## License

MIT
