# Database assets and SQL workflow

CMS LT uses reviewed SQL scripts for all database schema and data changes.

## Rules

- Do not create or run CodeIgniter Migration classes.
- Do not create or run CodeIgniter Seeder classes.
- Store project-owned SQL change scripts under `database/sql/`.
- Use ordered, descriptive filenames, for example `001_create_identity_tables.sql`.
- Every script must state its purpose, preconditions, affected objects, execution order, and verification queries.
- Include rollback SQL only when rollback is safe and deterministic; otherwise document the recovery/backup procedure.
- The project owner executes the SQL in phpMyAdmin or MySQL after reviewing it.
- Never claim the database was changed until the owner confirms execution and provides the result.
- Test fixtures are not production seed data and must remain isolated from production.

## Current state

No CMS LT application schema is declared in this directory yet. The ERD in `docs/diagrams/04-ENTITY-RELATIONSHIP.md` is a design artifact, not an executed schema. SQL scripts will be added only when the corresponding schema unit is ready and reconciled with the ERD and requirements.
