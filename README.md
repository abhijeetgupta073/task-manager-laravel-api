# Task & Project Management API

Laravel REST API for the React task manager. It uses Laravel Sanctum for API
tokens and PostgreSQL for shared task data.

## Local setup

Requirements: PHP 8.2+, Composer, and a PostgreSQL database.

1. Copy `.env.example` to `.env` and set `DB_HOST`, `DB_DATABASE`,
   `DB_USERNAME`, `DB_PASSWORD`, and `DB_SSLMODE` for your PostgreSQL provider.
2. Set `CORS_ALLOWED_ORIGINS=http://localhost:5173`.
3. Run:

   ```powershell
   composer install
   php artisan key:generate
   php artisan migrate --seed
   php artisan serve --port=8000
   ```

Local seed credentials are `admin@example.com` / `Admin@123` and
`user@example.com` / `User@123`. Do not use these credentials in production.

## Render deployment

Create a Render Web Service from this repository and use its `render.yaml`
Blueprint. Configure the database environment variables with the PostgreSQL
provider's connection details. For Supabase, use the Session Pooler details if
the Render network cannot connect to the Direct connection.

Set `APP_KEY` to the output of `php artisan key:generate --show`, and set
`APP_URL` and `CORS_ALLOWED_ORIGINS` to the deployed service URLs. Set unique,
strong values for `SEED_ADMIN_EMAIL`, `SEED_ADMIN_PASSWORD`, `SEED_USER_EMAIL`,
and `SEED_USER_PASSWORD`; the production seeder refuses to use local defaults.

The service health check is `/up`. API routes are under `/api`.
