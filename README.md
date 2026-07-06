# Job Bridge

Job Bridge is a Laravel-based job matching platform for connecting applicants, employers, and platform administrators. The app includes public job browsing, applicant dashboards, employer hiring tools, admin moderation screens, messaging, saved jobs, contracts, and support pages.

The Laravel application lives in the `finals-project` directory.

## Tech Stack

- Laravel 12
- PHP 8.2+
- Laravel Fortify for authentication and two-factor authentication
- Livewire 3 for interactive dashboards and workflows
- Inertia React assets for starter-kit pages
- Vite, TypeScript, Tailwind CSS, and Radix UI components
- SQLite by default, with MySQL, MariaDB, PostgreSQL, and SQL Server supported through Laravel configuration

## Features

- Public landing page, feature pages, live jobs board, talents page, and skill graph
- Applicant account flow with job browsing, job applications, saved jobs, profile/resume management, messages, contracts, and settings
- Employer account flow with company profile, job posting, job management, applicant review, shortlisting, messages, contracts, and settings
- Admin area for dashboards, user and employer management, job moderation, restored/trashed records, disputes, and analytics routes
- Support pages for help, Q&A, contact, reporting, and support message submission
- Seeded demo data for applicants, employers, jobs, skills, applications, interviews, and disputes

## Requirements

- PHP 8.2 or newer
- Composer
- Node.js and npm
- SQLite, or another Laravel-supported database

## Installation

Clone the repository and move into the Laravel app:

```bash
git clone https://github.com/nikkineilcarino-collab/job-bridge.git
cd job-bridge/finals-project
```

Install PHP and JavaScript dependencies:

```bash
composer install
npm install
```

Create the environment file and app key:

```bash
cp .env.example .env
php artisan key:generate
```

If you are using the default SQLite setup, create the database file:

```bash
touch database/database.sqlite
```

On Windows PowerShell, use:

```powershell
New-Item -ItemType File -Path database/database.sqlite -Force
```

Run migrations and seed demo data:

```bash
php artisan migrate --seed
```

Build frontend assets:

```bash
npm run build
```

## Running Locally

Start the full local development stack:

```bash
composer run dev
```

This runs the Laravel server, queue listener, log tailing, and Vite development server together.

You can also run the app manually in separate terminals:

```bash
php artisan serve
npm run dev
```

The Laravel app is usually available at `http://127.0.0.1:8000`.

## Demo Accounts

After running the seeders, these accounts are available:

| Role | Email | Password |
| --- | --- | --- |
| Admin | `admin123@jobbridge.test` | `admin123` |
| Applicant | `user@jobbridge.test` | `password` |
| Guest applicant | `guest@jobbridge.test` | `password` |

## Useful Commands

```bash
php artisan test
composer test
npm run types
npm run lint
npm run format
```

## Project Structure

```text
finals-project/
  app/              Laravel models, controllers, Livewire components, middleware, and providers
  database/         Migrations, factories, and seeders
  public/           Public assets and entry point
  resources/        Blade views, Livewire views, React pages, CSS, and TypeScript
  routes/           Web, API, console, and settings routes
  tests/            PHPUnit feature and unit tests
```

## Notes

- The default database connection in `.env.example` is SQLite.
- `php artisan migrate --seed` creates sample platform data for local testing.
- The app is organized as a multi-role platform: applicants use `employee` routes, employers use `employer` routes, and administrators use `admin` routes.
