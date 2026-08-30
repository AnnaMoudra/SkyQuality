# AGENTS.md - SkyQuality

Repository instructions for AI coding agents working on `SkyQuality`.

## Project Summary

- Web application for collecting and analysing sky brightness measurements.
- Legacy Nette application migrated from PHP 5/Nette 2; preserve existing public behaviour and URLs.
- Main domain entities: users, locations, observations, SQM measurements, photographs, and comments.

## Tech Stack

- PHP 8.5
- Nette 3.3, Latte, and NEON
- MariaDB/MySQL via Nette Database
- Composer
- Nette Tester
- Docker Compose for isolated PHP/MariaDB scenarios

## Repository Layout

- `app/presenters/` – HTTP actions and page data.
- `app/forms/` – Nette form definitions and factories.
- `app/model/` – application model and user management.
- `app/templates/` – Latte templates.
- `app/config/` – NEON configuration; local configuration contains secrets.
- `bin/` – CLI and installation helpers, including `patch-mesour.php`.
- `tests/` – Nette Tester `.phpt` tests.
- `www/` – public document root and frontend assets.

## Repo Guardrails

- Keep changes focused, backward-compatible, and free of unrelated refactoring.
- Preserve routes, database table/column names, and existing data formats unless a migration is explicit.
- New application logic requires a test or an extension of the relevant smoke/integration coverage.
- Use Nette DI and Nette Database; parameterise database input and never build SQL from user input.
- Preserve validation, CSRF protection (`addProtection()`), authentication, authorisation, and upload/delete behaviour.
- Never log or store plaintext passwords. Keep credentials in ignored local configuration, never in tracked files.
- Use an isolated Docker database for write scenarios; never test against production data.
- Do not edit `vendor/` manually. Mesour compatibility belongs in the idempotent `bin/patch-mesour.php`.
- Before schema/data changes, create and verify a backup and document rollback.
- Preserve the `Europe/Prague` timezone and verify changes against existing data.

## Planning Sources

- `TASKS.md` is the active, prioritised backlog and verification checklist.
- `docs/ROADMAP.md` is the stable strategic direction and priority order.
- `docs/MIGRATION_PLAN_PHP8_NETTE.md` records migration status, known limitations, and verified scenarios.
- `docs/DEPLOYMENT_CHECKLIST.md` defines release, deployment, and rollback checks.
- `README.md` defines local setup and Docker usage.

When sources conflict, follow this order: explicit user request, this file, `TASKS.md`, `docs/ROADMAP.md`, then the supporting documentation. Update `TASKS.md` when work is completed and update the roadmap only when priorities or phases change. For non-trivial work, record the plan, risks, and verification steps in the task or linked documentation.

## Completion Gates

Run the checks relevant to the change:

```bash
composer validate
composer audit --locked
vendor/bin/tester tests -s
find app bin tests -type f -name '*.php' -print0 | xargs -0 -n1 php -l
vendor/bin/latte-lint app/templates
vendor/bin/neon-lint app/config
```

- Route, DI, or configuration changes must pass `tests/MigrationSmokeTest.phpt`.
- Form, authentication, observation, photograph, or destructive-action changes require the corresponding HTTP scenario from the migration plan.
- If a check cannot run because of the environment, report the exact command and reason. `--ignore-platform-reqs` is diagnostic only.
- Review `git diff` and `git status` before finishing; report changed files, checks run, failures, and remaining manual steps.
