# Sistem IT Support & Helpdesk

A Laravel web application developed as a university group project to organize IT issue reports, technician selection, and troubleshooting guides. Users submit problems and select eligible support staff, while administrators manage reports, technician records, and knowledge-base content.

This documentation describes the Laravel application in the repository root, using its routes, controllers, models, migrations, and seeders as the source of truth.

## Main Features

- **Authentication and roles:** registration, login, remember-me login, logout, and separate `admin` and `user` routes. New registrations receive the `user` role.
- **Issue reporting:** users submit a Hardware, Network, or Software problem with a description, contact details, and a priority of `6 Jam`, `24 Jam`, or `48 Jam`.
- **Technician selection:** eligible technicians are filtered by expertise and availability; the selected technician is saved to the user's report.
- **Report administration:** administrators can search reports by reporter, category, or title; filter by status; view paginated results and report counts; edit or delete reports; and switch status between `On Progress` and `Selesai`.
- **Technician administration:** administrators can create, view, update, and delete technician records.
- **Troubleshooting guides:** administrators maintain articles, while both roles can search, filter, and read guides.

## Modules

### Kategori Masalah IT

The `KategoriMasalah` model stores category names, descriptions, and priority values in `kategori_masalah`. The report form uses three categories: **Hardware**, **Network**, and **Software**. Users choose the priority for each report separately.

`KategoriController` and category management views contain search, create/update, and delete logic. However, category management routes are **not registered in `routes/web.php`**, so these screens are not currently available through the application's routed interface. Initial categories are supplied by `KategoriMasalahSeeder`.

### Teknisi / Support Staff

The `Teknisi` model stores a technician's name, expertise, internal contact, and availability in hours. Administrators manage these records at `/admin/teknisi`.

After submitting a report, a user selects a technician whose expertise matches the report category:

| Report category | Technician expertise |
| --- | --- |
| Hardware | Hardware |
| Network | Network |
| Software | DB |

Availability is matched against the report's requested priority:

| Report priority | Eligible availability values |
| --- | --- |
| 6 Jam | 6 hours |
| 24 Jam | 6 or 24 hours |
| 48 Jam | 6, 24, or 48 hours |

The application checks report ownership and technician eligibility when saving a selection, then displays a confirmation page. Technicians are managed records; the current authentication roles are `admin` and `user`.

### Knowledge Base / FAQ

This module is implemented as **Panduan** articles through `ArtikelController` and the `Artikel` model. Each article contains a category, title, description, and troubleshooting steps. Supported article categories are `NETWORK`, `HARDWARE`, and `SOFTWARE`.

Administrators create, edit, delete, and read articles at `/admin/artikel`. Users access guides at `/user/artikel`. Both lists support title/description search and category filtering. There is no separate question-and-answer FAQ model or FAQ workflow.

### Laporan Masalah

`LaporanMasalah` connects a report to its user, category, and optional technician. New reports receive an automatically generated title and the status `On Progress`. Administrators manage reports at `/admin/laporan` and can mark them `Selesai`.

## Tech Stack

| Layer | Technology used in the repository |
| --- | --- |
| Backend | PHP `^8.3`, Laravel `^13.17` |
| Views | Blade templates, HTML, JavaScript |
| Styling | Custom CSS in `public/css`; Font Awesome loaded by the main layout |
| Frontend tooling | Vite `^8.0.0`, Laravel Vite Plugin `^3.1`, Tailwind CSS `^4.0.0` |
| Database | MySQL, Eloquent ORM, Laravel migrations and seeders |
| Authentication | Laravel session authentication and custom role middleware |
| Development tools | Composer, npm, Laravel Pint, PHPUnit `^12.5.12` |

The active application layouts load custom CSS directly from `public/css`. The repository also includes Vite entry points in `resources/css` and `resources/js`.

## Installation

### 1. Prerequisites

Install PHP 8.3 or a compatible newer version, Composer, MySQL, Git, and Node.js/npm compatible with the dependencies in `package.json`. Enable PHP's MySQL PDO driver (`pdo_mysql`) and the extensions required by Composer dependencies. Laragon can provide the local PHP and MySQL environment on Windows.

Use MySQL for this application: migrations use `ALTER TABLE ... MODIFY ... ENUM`, and report category ordering uses `FIELD(...)`. The current code is not portable to SQLite without changes.

### 2. Get the project and install dependencies

```sh
git clone https://github.com/mythaananda/WAD-AISD-MYTHA-102022500148.git
cd WAD-AISD-MYTHA-102022500148
composer install
npm install --ignore-scripts
```

Run the following commands from this root directory, where `artisan` and `composer.json` are located.

### 3. Configure `.env`

For a new checkout, copy the example configuration:

```sh
cp .env.example .env
```

On Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

If `.env` already exists, update it instead of overwriting it. Configure the following values for your local environment:

```dotenv
APP_NAME="Sistem IT Support & Helpdesk"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=it_helpdesk
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
MAIL_MAILER=log
```

Replace the database credentials with those for your MySQL installation. The empty password shown above matches `.env.example` and should only be used if your local database is configured that way. Keep `.env` out of version control.

Generate the application key and clear any cached configuration:

```sh
php artisan key:generate
php artisan config:clear
```

### 4. Create the database and run migrations

Start MySQL and create the database through your SQL client or database administration tool:

```sql
CREATE DATABASE IF NOT EXISTS it_helpdesk
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
```

Run the migrations:

```sh
php artisan migrate
```

Migrations create the application tables (`users`, `kategori_masalah`, `teknisis`, `artikel`, and `laporan_masalah`) along with Laravel's session, cache, queue, and supporting tables. Later migrations add roles, availability, contact information, report priority, and technician relationships, and update the permitted report statuses.

### 5. Seed initial data

```sh
php artisan db:seed
```

`DatabaseSeeder` creates the demo accounts and calls the following seeders:

| Seeder | Initial data |
| --- | --- |
| `KategoriMasalahSeeder` | Hardware (`24 Jam`), Software (`48 Jam`), and Network (`6 Jam`) |
| `TeknisiSeeder` | Nine technicians covering Hardware, Network, and DB, each with 6-, 24-, and 48-hour availability options |

The category seeder skips insertion if any category already exists. The technician seeder creates missing records by technician name. Demo accounts are created only when their email addresses do not already exist; rerunning the seeder does not reset existing passwords.

Individual seeders can also be run:

```sh
php artisan db:seed --class=KategoriMasalahSeeder
php artisan db:seed --class=TeknisiSeeder
```

No article or report seeder is included. Add guides through an administrator account and submit reports through a user account.

### 6. Build assets and run Laravel

```sh
npm run build
php artisan serve
```

Open [http://localhost:8000](http://localhost:8000). Guests are redirected to `/login`. After login, administrators go to `/admin/laporan`, and users go to `/user/laporan/tambah`.

When developing Vite-managed assets, run `npm run dev` in a separate terminal alongside `php artisan serve`.

## Demo Accounts

These accounts are defined in `database/seeders/DatabaseSeeder.php` and become available after seeding:

| Role | Name | Email | Password |
| --- | --- | --- | --- |
| Admin | Admin | `admin@helpdesk.com` | `password` |
| User | User Demo | `user@helpdesk.com` | `password` |

Use these credentials for local demonstrations only. Newly registered users must supply a password of at least eight characters containing uppercase and lowercase letters, a number, and a symbol, with matching confirmation.

## Team and Project Structure

The configured course repository identifies this project as **SI-49-09, Tim 12**. Member names, student IDs, and individual module assignments are not documented in the inspected application files, so no member roster is assumed here.

The implementation follows Laravel's MVC structure:

```text
app/
  Http/
    Controllers/       Authentication, reports, categories, technicians, articles
    Middleware/        RoleMiddleware for admin/user access
  Models/              User, KategoriMasalah, Teknisi, Artikel, LaporanMasalah
bootstrap/
  app.php              Application setup, routing, and middleware registration
config/                Application, database, session, and service configuration
database/
  factories/           User factory
  migrations/          Database schema and subsequent changes
  seeders/             Demo accounts, categories, and technicians
public/
  css/                 Application and authentication styles
  images/              Login/register illustration
resources/
  css/                 Vite CSS entry point
  js/                  Vite JavaScript entry point
  views/
    admin/             Report, technician, article, and category views
    auth/              Login and registration
    user/              Report form, article list, and category view
    artikel/           Article views, including the shared detail page
    kategori/          Additional category views
    teknisi/           Technician selection and confirmation views
    layouts/           Shared application and authentication layouts
routes/
  web.php              Active web routes and role-based access groups
  console.php          Console routes
storage/               Logs, sessions, compiled views, and application files
tests/                 Existing example feature and unit tests
```

| Functional area | Main controller | Main model |
| --- | --- | --- |
| Authentication | `AuthController` | `User` |
| Kategori Masalah IT | `KategoriController` | `KategoriMasalah` |
| Teknisi / Support Staff | `TeknisiController` | `Teknisi` |
| Knowledge Base / FAQ | `ArtikelController` | `Artikel` |
| Laporan Masalah | `LaporanMasalahController` | `LaporanMasalah` |

Use `routes/web.php` to determine which screens are currently accessible; the presence of a Blade file alone does not mean that it has an active route.
