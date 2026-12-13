# API Test Matrix — EduLearn Service API

This matrix documents positive, negative, and security test scenarios (minimum 5 scenarios per resource group) aligned with Week 7 (`INF60256` / `INF60156`). All scenarios are verified automatically in `tests/Feature/Api/` and mirrored in `docs/postman_collection.json`.

## 1. Authentication (`/api/v1/auth/*`)

| ID | Type | Scenario | Method & Endpoint | Expected Status | Expected Behavior |
|---|---|---|---|---:|---|
| AUTH-01 | Positive | Register a new student account | `POST /api/v1/auth/register` | `201` | Creates user with `role = student` and returns JWT access token. |
| AUTH-02 | Security | Register attempt with `role: "admin"` payload | `POST /api/v1/auth/register` | `201` | Server ignores client-supplied role and enforces `role = student` (no privilege escalation). |
| AUTH-03 | Negative | Register with duplicate email or weak password | `POST /api/v1/auth/register` | `422` | Returns `VALIDATION_ERROR` with field details. |
| AUTH-04 | Positive | Login with valid credentials | `POST /api/v1/auth/login` | `200` | Returns signed HS256 JWT (`token_type: Bearer`, `expires_in`, user profile). |
| AUTH-05 | Negative | Login with wrong password | `POST /api/v1/auth/login` | `401` | Returns generic `INVALID_CREDENTIALS` message (prevents email enumeration). |
| AUTH-06 | Negative | Access `/auth/me` without Bearer token or with tampered token | `GET /api/v1/auth/me` | `401` | Returns `UNAUTHENTICATED` JSON error envelope. |
| AUTH-07 | Security | Replay JWT token after `POST /auth/logout` | `GET /api/v1/auth/me` | `401` | Revoked `jti` is rejected by `AuthenticateJwt` middleware. |
| AUTH-08 | Positive | Refresh token rotates token and revokes previous `jti` | `POST /api/v1/auth/refresh` | `200` | Returns new valid JWT; old token returns `401`. |

## 2. Courses (`/api/v1/courses`)

| ID | Type | Scenario | Method & Endpoint | Expected Status | Expected Behavior |
|---|---|---|---|---:|---|
| CRS-01 | Positive | List published courses with `category`, `level`, `search`, `per_page` | `GET /api/v1/courses?category=game_dev&per_page=5` | `200` | Returns paginated published courses with `meta.pagination`. Drafts excluded. |
| CRS-02 | Positive | Instructor creates a new course | `POST /api/v1/courses` | `201` | Persists course owned by authenticated instructor with unique slug. |
| CRS-03 | Security (RBAC) | Student attempts to create a course | `POST /api/v1/courses` | `403` | Blocked by `EnsureRole` middleware (`FORBIDDEN`). |
| CRS-04 | Security (BOLA) | Instructor B attempts to update Instructor A's course | `PATCH /api/v1/courses/{id}` | `403` | Blocked by `CoursePolicy` ownership check. |
| CRS-05 | Positive | Admin updates or deletes any instructor's course | `DELETE /api/v1/courses/{id}` | `204` | Admin role passes policy and deletes course + cascaded modules. |
| CRS-06 | Negative | Create course with invalid category or missing title | `POST /api/v1/courses` | `422` | Returns `VALIDATION_ERROR` with exact field errors. |
| CRS-07 | Negative | Fetch non-existent course ID | `GET /api/v1/courses/999999` | `404` | Returns `NOT_FOUND` JSON error envelope without stack trace. |

## 3. Course Modules (`/api/v1/courses/{course}/modules`)

| ID | Type | Scenario | Method & Endpoint | Expected Status | Expected Behavior |
|---|---|---|---|---:|---|
| MOD-01 | Positive | List modules of a published course ordered by `order_index` | `GET /api/v1/courses/{id}/modules` | `200` | Returns ordered module list. |
| MOD-02 | Positive | Course owner creates a module | `POST /api/v1/courses/{id}/modules` | `201` | Creates module linked to parent course. |
| MOD-03 | Security (BOLA) | Another instructor attempts to add or delete a module | `POST /api/v1/courses/{id}/modules` | `403` | Blocked by `ModulePolicy` checking parent course ownership. |
| MOD-04 | Negative | Update a module using a mismatched parent course ID | `PATCH /api/v1/courses/{other}/modules/{mod}` | `404` | Scoped route binding rejects cross-course ID mismatch. |
| MOD-05 | Negative | Create module with invalid `content_type` or negative duration | `POST /api/v1/courses/{id}/modules` | `422` | Returns `VALIDATION_ERROR`. |

## 4. Enrollments (`/api/v1/enrollments`)

| ID | Type | Scenario | Method & Endpoint | Expected Status | Expected Behavior |
|---|---|---|---|---:|---|
| ENR-01 | Positive | Student enrolls in a published course | `POST /api/v1/enrollments` | `201` | Creates active enrollment at `0%` progress. |
| ENR-02 | Negative | Student enrolls twice in the same course | `POST /api/v1/enrollments` | `409` | Returns `CONFLICT` preventing duplicate enrollment. |
| ENR-03 | Negative | Student enrolls in a `draft` course | `POST /api/v1/enrollments` | `422` | Business rule rejects enrolling in unpublished course. |
| ENR-04 | Positive | Student updates own progress to `100` | `PATCH /api/v1/enrollments/{id}` | `200` | Auto-transitions `status` to `completed` and sets `completed_at`. |
| ENR-05 | Security (BOLA) | Student B tries to view, update, or delete Student A's enrollment | `GET/PATCH/DELETE /api/v1/enrollments/{id}` | `403` | Blocked by `EnrollmentPolicy` (anti-BOLA). |
| ENR-06 | Negative | Update progress with `progress_percent: 150` or `-10` | `PATCH /api/v1/enrollments/{id}` | `422` | Validation rejects out-of-range integer. |

## 5. Game Scores, Leaderboard & Rate Limiting (`/api/v1/scores`, `/leaderboard`)

| ID | Type | Scenario | Method & Endpoint | Expected Status | Expected Behavior |
|---|---|---|---|---:|---|
| SCR-01 | Positive | Authenticated student submits a valid game score | `POST /api/v1/scores` | `201` | Saves score and invalidates cached course leaderboard. |
| SCR-02 | Negative | Submit manipulated score where `score > max_score` or `score < 0` | `POST /api/v1/scores` | `422` | Business validation rejects score tampering. |
| SCR-03 | Positive | Fetch public leaderboard for a course | `GET /api/v1/courses/{id}/leaderboard` | `200` | Returns ranked top scores with player name only (no email/PII). |
| SCR-04 | Security (BOLA) | Student B tries to delete Student A's game score | `DELETE /api/v1/scores/{id}` | `403` | Blocked by `GameScorePolicy`. |
| SCR-05 | Security (DoS) | Exceed auth rate limit (>10 req/min on login) | `POST /api/v1/auth/login` | `429` | Returns `RATE_LIMIT_EXCEEDED` JSON error with `Retry-After` header. |
| SCR-06 | Security (CORS) | Preflight `OPTIONS` request from allowed origin | `OPTIONS /api/v1/courses` | `204` | Returns `Access-Control-Allow-Origin` matching configured origins. |
