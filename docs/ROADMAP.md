# SkyQuality roadmap

This document describes the strategic order of work. It is intentionally smaller and more stable than `TASKS.md`.

## Current state

The application runs on PHP 8.5 and Nette 3.3. The PHP/Nette migration, Docker environment, major route smoke tests, and critical manual write scenarios have been completed. The project is now in stabilisation and maintainability work.

## Phase 1 – Stabilise the migrated application

- Keep the PHP 8.5/Nette 3.3 baseline reproducible.
- Preserve public routes, existing data semantics, and the deployment rollback path.
- Close the remaining clean-database and authenticated-user acceptance gaps.
- Keep the Mesour compatibility patch idempotent and covered by installation checks.

## Phase 2 – Protect data integrity and security

- Review table character sets and collations before making any data migration.
- Keep secrets out of tracked configuration and use isolated databases for write scenarios.
- Strengthen automated coverage for authentication, authorisation, CSRF, uploads, and destructive actions.
- Document backup and rollback requirements for every schema or data change.

## Phase 3 – Improve maintainability

- Reduce legacy presenter responsibilities where this can be done without changing behaviour.
- Replace abandoned dependencies only after feature parity and migration safety are demonstrated.
- Improve type safety and test coverage incrementally around the most critical use cases.

## Phase 4 – Product evolution

- Consider new user-facing functionality only after the migrated baseline is stable and supported by regression tests.
- Treat changes to the observation/data model as explicit migrations with a verified backup and rollback plan.

## Prioritisation

1. Data safety, authentication, authorisation, and production stability.
2. Reproducible tests and deployment.
3. Maintainability and dependency replacement.
4. New product functionality.

The active task list is maintained in [`TASKS.md`](../TASKS.md). Completed migration details remain in [`MIGRATION_PLAN_PHP8_NETTE.md`](MIGRATION_PLAN_PHP8_NETTE.md).
