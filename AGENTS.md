# Repository Guidelines

## Project Structure & Module Organization

This repository wraps a Laravel/Inertia application in Docker. The application code lives in `example-app/`; Docker assets live in `docker/`, and service orchestration is defined in `docker-compose.yml`.

Inside `example-app/`, backend code is in `app/`, routes are in `routes/`, configuration is in `config/`, database migrations, factories, and seeders are in `database/`, and Pest tests are in `tests/Feature` and `tests/Unit`. Frontend source is in `resources/js`, shared styles are in `resources/css`, Blade shell views are in `resources/views`, and public assets are in `public/`.

## Build, Test, and Development Commands

Run application commands from `example-app/` unless noted.

- `docker compose up -d`: start Nginx, PHP-FPM, and MySQL from the repository root.
- `composer run setup`: install PHP and JS dependencies, create `.env`, generate the app key, migrate, and build assets.
- `composer run dev`: run the Laravel development workflow.
- `npm run dev`: start the Vite frontend dev server.
- `npm run build`: build production frontend assets.
- `composer test`: clear config, check PHP style and static analysis, then run tests.
- `composer run ci:check`: run frontend linting, formatting checks, TypeScript checks, and backend tests.

## Coding Style & Naming Conventions

Follow Laravel conventions for PHP: PSR-4 classes under `App\`, controllers in `app/Http/Controllers`, models in `app/Models`, and descriptive method names. Use explicit types where practical. PHP formatting is handled by Laravel Pint via `composer run lint` or checked with `composer run lint:check`.

Frontend code uses TypeScript, React, Inertia, Vite, and Tailwind. Keep page components in `resources/js/pages`, shared types in `resources/js/types`, and utilities in `resources/js/lib`. Use PascalCase for React components and camelCase for functions, variables, and hooks. Use `npm run format:check`, `npm run lint:check`, and `npm run types:check` before submitting frontend changes.

## Testing Guidelines

This project uses Pest with Laravel’s test runner. Place request and workflow tests in `tests/Feature`; place isolated logic tests in `tests/Unit`. Name tests descriptively and prefer feature tests for user-visible behavior. Run the full suite with `composer test`; during development, use `php artisan test --filter=Name` from `example-app/` for a focused run.

## Commit & Pull Request Guidelines

The current history uses short, imperative commit subjects such as `Added basic structure` and `Updated volume mapping`. Keep commits concise and focused.

Pull requests should include a brief summary, testing performed, linked issues when applicable, and screenshots for UI changes. Note any required environment or migration steps, especially changes involving Docker, `.env`, database schema, or frontend build behavior.

## Security & Configuration Tips

Do not commit secrets. Root `.env` values drive Docker ports and database credentials; application secrets belong in `example-app/.env`. Keep generated dependencies and build artifacts out of reviews unless intentionally updated.
