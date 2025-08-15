plusMove API

Overview
- plusMove is a Laravel-based REST API for managing Orders, Deliveries, and Packages.
- Authentication uses Laravel Passport (Bearer tokens).

Quick start
1) Prerequisites
- PHP 8.2+
- Composer
- MySQL/PostgreSQL (or any DB supported by Laravel)
- Node.js (optional, for frontend/build tooling)

2) Clone and install
- git clone <repo-url>
- cd plusMove
- composer install

3) Environment
- cp .env.example .env (if .env exists, verify values)
- Set DB_* values for your database.
- php artisan key:generate

4) Database
- Create the configured database.
- php artisan migrate

5) Passport (API auth)
- php artisan passport:install
- Ensure the API guard is set to passport in config/auth.php if needed (guard name used in routes is auth:api).

6) Run the app
- php artisan serve
- API base URL (default): http://localhost:8000/api/v1

Run with Laravel Sail (Docker)
- Prerequisites: Docker Desktop (with WSL2 on Windows). On Windows, run commands from WSL (Ubuntu) or Git Bash.
- Install dependencies (first time): composer install
- Copy env: cp .env.example .env and set these Sail-friendly values:
  - DB_CONNECTION=mysql
  - DB_HOST=mysql
  - DB_PORT=3306
  - DB_DATABASE=plusmove
  - DB_USERNAME=sail
  - DB_PASSWORD=password
- Generate key: php artisan key:generate
- Start containers: ./vendor/bin/sail up -d
- Run migrations: ./vendor/bin/sail artisan migrate
- Install Passport keys: ./vendor/bin/sail artisan passport:install
- Base URL (Sail): http://localhost/api/v1 (port 80 by default)
- Run tests: ./vendor/bin/sail test
- Stop containers: ./vendor/bin/sail down
- Tip: You can create a shell alias for convenience: alias sail="./vendor/bin/sail" then use sail up -d, sail artisan migrate, etc.

OpenAPI/Swagger documentation
- The OpenAPI 3.0 spec is provided at: docs/openapi.yaml
- View options:
  - Redocly CLI: npx @redocly/cli preview-docs docs/openapi.yaml
  - Swagger UI (Docker):
    docker run -p 8080:8080 -e SWAGGER_JSON=/foo/openapi.yaml -v %cd%/docs:/foo swaggerapi/swagger-ui
    Then open http://localhost:8080
  - VS Code or JetBrains plugins can preview YAML specs.

Authentication flow
- Register: POST /api/v1/auth/register (name, email, password)
- Login: POST /api/v1/auth/login (email, password) -> returns access_token
- Use token: add header Authorization: Bearer <token>
- Me: GET /api/v1/auth/me
- Logout: POST /api/v1/auth/logout

Authorization and policies
- Important: Authorization policies are currently NOT integrated in this project. Routes and controllers rely on authentication (Bearer tokens) but do not enforce per-resource authorization via Laravel policies/gates.
- Implications: Any authenticated user with access to an endpoint may perform the action unless the controller explicitly restricts it.
- How to enable policies (optional):
  1) Register models to policies in app/Providers/AuthServiceProvider.php, e.g.:
     protected $policies = [\App\Models\Delivery::class => \App\Policies\DeliveryPolicy::class];
  2) Use authorization in controllers/routes: $this->authorize('view', $delivery); or middleware: ->middleware('can:view,delivery').
  3) Ensure your User model exposes role helpers that policies rely on (e.g., isAdmin(), hasRole()).

Core resources and endpoints
- Packages: /api/v1/packages
  - GET list (paginated), POST create, GET /{id}, PUT /{id}, DELETE /{id}
- Orders: /api/v1/orders
  - GET list (paginated), POST create, GET /{id}, PUT /{id}, DELETE /{id}
- Deliveries: /api/v1/deliveries
  - GET list, POST create, GET /{id}, PUT /{id}, DELETE /{id}

Sample requests (PowerShell curl examples)
- Login
  curl -X POST "http://localhost:8000/api/v1/auth/login" -H "Content-Type: application/json" -d '{"email":"user@example.com","password":"secret"}'

- Create Order
  curl -X POST "http://localhost:8000/api/v1/orders" -H "Authorization: Bearer <token>" -H "Content-Type: application/json" -d '{"order_no":"ORD-1001","customer_id":1,"pickup_address":"123 A St","dropoff_address":"987 B Ave","city_id":1,"status":"pending"}'

- List Packages
  curl -X GET "http://localhost:8000/api/v1/packages" -H "Authorization: Bearer <token>"

Validation and responses
- All endpoints return JSON.
- Validation errors return 422 with a message and errors object.
- See docs/openapi.yaml for detailed request/response schemas.

Development tips
- Run tests: php artisan test
- Code style: follow PSR-12 (optional tooling via composer or IDE).
- .env: never commit secrets.

Troubleshooting
- 401 Unauthorized: ensure Bearer token present and valid; re-login if expired.
- 419/CSRF: API routes are stateless; ensure you hit /api/v1 paths, not web routes.
- DB connection errors: verify DB_* in .env and that the database exists.
- Passport errors: try php artisan passport:install and clear caches (php artisan config:clear; php artisan cache:clear).

Contributing
- Open a PR with a clear description.
- Update docs/openapi.yaml and README.md when changing endpoints.
