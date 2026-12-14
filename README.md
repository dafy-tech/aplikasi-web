# EduLearn Service API (Laravel 13)

Backend RESTful API for an interactive learning media and educational game score platform, built for `INF60256` (Perancangan dan Pengembangan Service API) and `INF60156` (Praktik Perancangan dan Pengembangan Service API), Program Studi S1 Teknologi Informasi, DPTEI Fakultas Teknik UNY.

This README is for students, instructors, and reviewers who want to run, test, and inspect the API locally. It covers setup, demo accounts, endpoints, OpenAPI/Swagger UI, Postman testing, and security verification.

## Features Mapped to RPS Weeks 1–16

- **Design-First OpenAPI 3.0 (`docs/openapi.yaml`)** and interactive Swagger UI at `/api/docs`.
- **Product Backlog (`docs/PRODUCT_BACKLOG.md`)** and **API Test Matrix (`docs/TEST_MATRIX.md`)**.
- **RESTful Full CRUD** with query filtering, searching, sorting, and pagination (`/api/v1/courses`, nested `/api/v1/courses/{course}/modules`, `/api/v1/enrollments`, `/api/v1/scores`).
- **Stateless JWT Authentication (HS256)** in `app/Services/JwtService.php` with algorithm pinning, token rotation (`/auth/refresh`), and revocation blacklist (`/auth/logout`).
- **RBAC + Anti-BOLA Protection** via `EnsureRole` middleware (`student`, `instructor`, `admin`) and Laravel Policies (`CoursePolicy`, `ModulePolicy`, `EnrollmentPolicy`, `GameScorePolicy`).
- **Rate Limiting, CORS, Response Caching & Safe JSON Errors** (`10 req/min` on auth endpoints, `60 req/min` on standard API endpoints, cached course game leaderboards, standardized error payloads without stack trace leaks).
- **Interactive Web Client** at `/api-demo` consuming `/api/v1/*` with a live HTTP Request/Response Inspector.
- **Ready-to-Import Postman Collection** at `docs/postman_collection.json`.

## Before You Begin

Make sure you have:

- PHP 8.3 or newer with `pdo_sqlite` enabled
- Composer 2.x

## Quick Start

1. Install Composer dependencies:

   ```bash
   composer install
   ```

2. Create the environment file, generate application and JWT keys, and prepare the SQLite database:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   Set a strong random value for `JWT_SECRET` in `.env` (at least 32 characters).

3. Run migrations and seed the demo data:

   ```bash
   php artisan migrate --seed
   ```

4. Start the local server:

   ```bash
   php artisan serve
   ```

5. Open these URLs in your browser:

   - **EduLearn Website (Ready-to-Use End-User UI):** `http://127.0.0.1:8000/` (or `/edulearn`)
   - **Swagger UI (OpenAPI 3.0 Docs):** `http://127.0.0.1:8000/api/docs`
   - **Developer API Studio (Live HTTP Inspector):** `http://127.0.0.1:8000/api-demo`
   - **Health check:** `http://127.0.0.1:8000/api/v1/health`
   - **Existing starter page:** `http://127.0.0.1:8000/awal`

## Seeded Demo Accounts

All seeded demo accounts use password `Password123!`:

| Role | Name | Email | Capabilities |
|---|---|---|---|
| `admin` | Admin DPTEI UNY | `admin@edulearn.test` | Full access to all courses, modules, enrollments, and scores |
| `instructor` | Indra Hidayatulloh | `instructor@edulearn.test` | Manages own courses and modules; views student scores |
| `instructor` | Muhammad Resa Arif | `instructor2@edulearn.test` | Second instructor account for testing cross-instructor anti-BOLA |
| `student` | Dinta Ayu Febriyanti | `student@edulearn.test` | Browses published courses, manages own enrollments and game scores |
| `student` | Raka Pratama | `student2@edulearn.test` | Second student account for testing cross-student anti-BOLA |

## API Endpoint Summary

| Method | Endpoint | Access | Purpose |
|---|---|---|---|
| `GET` | `/api/v1/health` | Public | Service status and version |
| `POST` | `/api/v1/auth/register` | Public (`10/min`) | Register a new `student` account and return JWT |
| `POST` | `/api/v1/auth/login` | Public (`10/min`) | Sign in and receive HS256 JWT |
| `GET` | `/api/v1/auth/me` | JWT | Retrieve authenticated user profile |
| `POST` | `/api/v1/auth/refresh` | JWT | Issue a new JWT and revoke the previous `jti` |
| `POST` | `/api/v1/auth/logout` | JWT | Revoke current JWT `jti` |
| `GET` | `/api/v1/courses` | Public / Optional JWT | Filter, search, sort, and paginate courses |
| `GET` | `/api/v1/courses/{course}` | Public / Owner / Admin | View course detail and modules |
| `POST` | `/api/v1/courses` | JWT (`instructor`, `admin`) | Create a course |
| `PATCH` | `/api/v1/courses/{course}` | JWT (Owner or `admin`) | Update a course |
| `DELETE` | `/api/v1/courses/{course}` | JWT (Owner or `admin`) | Delete a course |
| `GET` | `/api/v1/courses/{course}/modules` | Public / Owner / Admin | List ordered modules |
| `POST` | `/api/v1/courses/{course}/modules` | JWT (Owner or `admin`) | Add a module |
| `PATCH` | `/api/v1/courses/{course}/modules/{module}` | JWT (Owner or `admin`) | Update a module |
| `DELETE` | `/api/v1/courses/{course}/modules/{module}` | JWT (Owner or `admin`) | Delete a module |
| `GET` | `/api/v1/enrollments` | JWT | List own enrollments (all for `admin`) |
| `POST` | `/api/v1/enrollments` | JWT (`student`, `admin`) | Enroll in a published course (`409` on duplicate) |
| `GET` | `/api/v1/enrollments/{enrollment}` | JWT (Owner or `admin`) | View one enrollment (anti-BOLA) |
| `PATCH` | `/api/v1/enrollments/{enrollment}` | JWT (Owner or `admin`) | Update learning progress (`100%` marks completed) |
| `DELETE` | `/api/v1/enrollments/{enrollment}` | JWT (Owner or `admin`) | Delete enrollment |
| `GET` | `/api/v1/scores` | JWT | View game score history |
| `POST` | `/api/v1/scores` | JWT | Submit educational game score (invalidates leaderboard cache) |
| `DELETE` | `/api/v1/scores/{score}` | JWT (Owner or `admin`) | Delete a score entry |
| `GET` | `/api/v1/courses/{course}/leaderboard` | Public (cached 60s) | Ranked top scores without user emails |

## Testing and Code Quality

Run the automated PHPUnit test suite (covers auth, JWT revocation, RBAC, anti-BOLA, validation, caching, CORS, and rate limiting):

```bash
php artisan test
```

Check PSR-12 / Laravel Pint formatting:

```bash
./vendor/bin/pint --test
```

## Importing Into Postman

1. Open Postman and click **Import**.
2. Select `docs/postman_collection.json`.
3. Run **02. Auth → Login as Student** and **Login as Instructor**; the collection scripts automatically store the returned JWT tokens in collection variables.
4. Run any folder or use **Collection Runner** to execute all positive, negative, and security assertions.
