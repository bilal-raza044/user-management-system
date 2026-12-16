# User Management System

A React + TypeScript app for listing, searching, creating, editing and deleting users, backed by a CodeIgniter 4.7 REST API and MySQL.

| Part | Location | URL in development |
|------|----------|--------------------|
| Backend (CodeIgniter 4.7, PHP 8.2+) | project root | `http://localhost:8080/api` |
| Frontend (React 19, Vite, TypeScript) | `frontend/` | `http://localhost:3000` |

## Requirements

- PHP 8.2 or newer with the `intl`, `mbstring` and `mysqli` extensions. CodeIgniter 4.7 itself requires 8.2. Composer also needs `zip` (or Git) to unpack packages.
- Composer 2
- MySQL 8, or MariaDB 10.4 as shipped with XAMPP
- Node.js 22.18 or newer

**XAMPP:** `intl` and `zip` are off by default. In `C:\xampp\php\php.ini`, remove the `;` in front of `extension=intl` and `extension=zip`. `C:\xampp\php` must be on your `PATH`.

## Setup

Start MySQL, then run from the project root:

```bash
composer install
cp .env.example .env          # Windows cmd: copy .env.example .env
```

Set your MySQL username and password in `.env`, then:

```bash
php spark db:create user_management
php spark migrate
php spark db:seed MasterSeeder
php spark serve
```

`MasterSeeder` adds 1,000 sample users, plus the products and orders used by the original dashboard endpoints. Run it once, on an empty database. To start over: `php spark migrate:refresh`, then seed again.

In a second terminal:

```bash
cd frontend
npm install
cp .env.example .env
npm run dev
```

Open `http://localhost:3000`.

### Running from XAMPP's htdocs

Instead of the two development servers, Apache can serve everything from one address. Place the project in `C:\xampp\htdocs\user-management-system`, complete the database steps above, and set this in `.env`. Production mode matters here, because development error pages print the database settings:

```env
CI_ENVIRONMENT = production
app.baseURL = 'http://localhost/user-management-system/'
```

Build the frontend, then start Apache and MySQL in the XAMPP Control Panel:

```bash
cd frontend
npm install
npm run build:xampp
```

Open `http://localhost/user-management-system/`. Run the build again after changing the frontend. If the folder has another name, change it in `frontend/.env.xampp` too. The root `.htaccess` exposes only `public/`, and only to the local computer.

### Environment variables

| File | Variable | Purpose |
|------|----------|---------|
| `.env` | `database.default.*` | Application database |
| `.env` | `database.tests.*` | Separate database for automated tests |
| `.env` | `cors.default.allowedOrigins.0` | Origin allowed to call the API |
| `frontend/.env` | `VITE_API_BASE_URL` | API base URL, `http://localhost:8080/api` |

The frontend always uses port 3000 because the API only accepts that origin. To change it, edit both `frontend/vite.config.ts` and the CORS variable.

## API

All paths are relative to `http://localhost:8080/api`. Requests and responses are JSON.

| Method | Path | Success | Errors |
|--------|------|---------|--------|
| GET | `/users?q=&sort=&page=1&per_page=10` | 200 | |
| GET | `/users/{id}` | 200 | 404 |
| POST | `/users` | 201 | 400, 422 |
| PUT | `/users/{id}` | 200 | 400, 404, 422 |
| PATCH | `/users/{id}` | 200 | 400, 404, 422 |
| DELETE | `/users/{id}` | 204 | 404 |
| GET | `/dashboard/users` | 200 | |

- `q` matches first name, last name, email and telephone. Every word must match.
- `sort` is `last_name` or `age`, with a leading `-` for descending order. Without it, the newest users come first.
- `per_page` is limited to 100. A page past the end returns the last page.
- PUT replaces the whole user, so all required fields must be sent and an omitted `telephone` is cleared. PATCH changes only the fields sent.

| Field | Rule |
|-------|------|
| `first_name`, `last_name` | required, up to 100 characters |
| `email` | required, valid, unique, up to 254 characters |
| `gender` | required: `male`, `female` or `other` |
| `telephone` | optional, 7 to 20 digits, spaces, dashes or parentheses, may start with `+` |
| `age` | required, whole number from 1 to 120 |

A single user is returned as `{"data": {...}}`, a list as:

```json
{
  "data": [{ "id": 1, "first_name": "Ada", "last_name": "Lovelace", "email": "ada@example.com", "gender": "female", "telephone": null, "age": 36, "created_at": "2026-12-01 10:00:00", "updated_at": "2026-12-01 10:00:00" }],
  "meta": { "page": 1, "per_page": 10, "total": 1, "last_page": 1 }
}
```

Errors use CodeIgniter's standard format. For a 422, `messages` is keyed by field; otherwise it holds a single `error`:

```json
{ "status": 422, "error": 422, "messages": { "email": "This email is already in use." } }
```

## Tests

Backend: API tests against a real MySQL test database. Create it once, then run:

```bash
php spark db:create user_management_test
composer test
```

Frontend: unit tests, then type check and production build:

```bash
cd frontend
npm test
npm run build
```

## Architecture

```
app/Controllers/UserController.php       HTTP only: reads input, picks the status code
app/Controllers/DashboardController.php  Aggregate figures
app/Models/UserModel.php                 Fields, validation rules, search
app/Database/Migrations, Seeds           Schema and sample data
tests/database/UserApiTest.php           API tests
frontend/src/api.ts                      Every HTTP call and error translation
frontend/src/useUsers.ts                 Loads the list and figures, cancels outdated requests
frontend/src/validation.ts               Client-side validation
frontend/src/components/                 Table, dialogs, pagination, figures
```

Validation runs in the browser for quick feedback and again in `UserModel`, which is the authority. The unique index on `email` is the final guard when two requests arrive at the same moment, and is also reported as a 422.

## Assumptions

- The table is called `users`, following the naming of the existing backend.
- Gender is one of three values, and age is limited to 1 to 120, since the specification only says "required".
- The specification lists `/users`. The existing backend groups its API under `/api`, so the full path is `/api/users`.
- There is no login, because the specification does not ask for one. Do not expose the API publicly as it is.
- The news, product, student and order code came with the original backend and is not used by this frontend.
