# Product Backlog — EduLearn Service API

This backlog defines the backend features for **EduLearn Service API**, built for `INF60256` (Perancangan dan Pengembangan Service API) and `INF60156` (Praktik Perancangan dan Pengembangan Service API), Program Studi S1 Teknologi Informasi, DPTEI FT UNY.

## Scope

- **In scope:** Standalone RESTful backend API (Laravel 13), Design-First OpenAPI 3.0 specification, JWT stateless authentication with token revocation, RBAC and anti-BOLA ownership checks, rate limiting, CORS configuration, database migrations and seeders, Postman Collection, automated feature tests, and an interactive web client demo.
- **Out of scope:** Third-party payment gateways, email SMTP delivery, and real-time WebSocket chat.

## Actors and Roles

- `student`: Browses published courses and leaderboards, enrolls in courses, updates own learning progress, and submits educational game scores.
- `instructor`: Creates, updates, and deletes own courses and course modules, and views student game scores.
- `admin`: Full administrative access across courses, modules, enrollments, and game scores.

## Sprint Backlog

| ID | Sprint | User Story | Priority | Target Endpoints | Acceptance Criteria |
|---|---|---|---|---|---|
| BL-01 | Sprint 1 | As a developer, I need a health check and versioned API routing so clients can verify service availability. | High | `GET /api/v1/health` | Returns HTTP `200` with JSON envelope (`success`, `data.status`, `data.version`). |
| BL-02 | Sprint 1 | As a user, I want to register and sign in with JWT so I can call protected endpoints statelessly. | High | `POST /api/v1/auth/register`, `POST /api/v1/auth/login` | Register forces `student` role even if client passes `role: admin`. Login issues signed HS256 JWT with `exp` and `jti`. |
| BL-03 | Sprint 1 | As an authenticated user, I want to view my profile, refresh my token, and log out safely. | High | `GET /api/v1/auth/me`, `POST /api/v1/auth/refresh`, `POST /api/v1/auth/logout` | Refresh rotates JWT and revokes old `jti`. Logout revokes `jti` so replaying the old token returns HTTP `401`. |
| BL-04 | Sprint 1 | As a visitor or student, I want to search, filter, sort, and paginate published courses. | High | `GET /api/v1/courses`, `GET /api/v1/courses/{id}` | Supports `category`, `level`, `search`, `sort`, `per_page`, `page`. Draft courses stay hidden from non-owners. |
| BL-05 | Sprint 2 | As an instructor or admin, I want full CRUD for courses and nested modules with ownership protection. | High | `POST/PUT/PATCH/DELETE /api/v1/courses`, `/api/v1/courses/{id}/modules` | Students receive `403`. Instructors cannot edit or delete another instructor's course (`403` anti-BOLA). |
| BL-06 | Sprint 2 | As a student, I want to enroll in published courses and track my progress privately. | High | `GET/POST /api/v1/enrollments`, `GET/PATCH/DELETE /api/v1/enrollments/{id}` | Duplicate enrollment returns `409`. Accessing another student's enrollment returns `403` (anti-BOLA). Reaching `100%` marks status `completed`. |
| BL-07 | Sprint 2 | As a student playing an educational game, I want to submit scores and view a fast public leaderboard. | Medium | `GET/POST/DELETE /api/v1/scores`, `GET /api/v1/courses/{id}/leaderboard` | Rejects `score > max_score` (`422`). Leaderboard omits PII (no email) and caches responses with invalidation on new score submission. |
| BL-08 | Sprint 3 | As a security reviewer, I need rate limiting, CORS headers, and safe JSON error contracts enforced globally. | High | All `/api/v1/*` routes | Auth routes throttle at 10 req/min (`429`); standard API routes throttle at 60 req/min. Errors never leak stack traces. |
| BL-09 | Sprint 3 | As a QA engineer or lecturer, I need OpenAPI/Swagger UI, a Postman Collection, and automated tests for Demo Day. | High | `GET /api/docs`, `GET /api/openapi.yaml`, `GET /api-demo` | Swagger UI loads valid `docs/openapi.yaml`; `docs/postman_collection.json` imports cleanly; `php artisan test` passes 100%. |
