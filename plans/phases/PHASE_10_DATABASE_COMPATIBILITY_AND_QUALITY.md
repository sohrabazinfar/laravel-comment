# Phase 10 — Database Compatibility & Quality

## Objective
Deliver database compatibility and quality verification within the approved scope: MySQL, MariaDB, PostgreSQL, SQLite, CI, Pest, PHPStan, and Pint.

## Prerequisites
Read `AI_GUIDE.md`, `docs/SPECIFICATION.md`, `docs/ARCHITECTURE.md`, `docs/DATABASE.md`, `docs/PUBLIC_API.md`, `docs/DECISIONS.md`, and `plans/ROADMAP.md`.

Phases 01–09 must be complete. Platform baseline and quality tooling (OD-002) must be approved before implementation.

## Scope
- Make the test harness engine-selectable through environment variables for SQLite, MySQL, MariaDB, and PostgreSQL.
- Add CI coverage for the four approved database engines.
- Run Pest, PHPStan/Larastan, Laravel Pint, and Composer validation.
- Remove engine-specific test assumptions in favor of portable tests.
- Verify migrations, indexes, foreign keys, soft deletes, hierarchy traversal, visibility, search, deletion policies, transactions, and events across engines.
- Document verification status and any unverified limitations honestly.
- Fix portability defects required to satisfy approved behavior.

## Out of Scope
- No new features or domain behavior.
- No cache layer, UI, auth, notifications, or excluded features.
- No release publication (Phase 11).
- No production changes except portability fixes required by approved behavior.
- No engine-specific hierarchy extensions or unsupported database features.

## Detailed Requirements
- Test harness selects the database connection from environment variables, with SQLite as the local default.
- Connection encoding must be selected per driver; do not reuse MySQL charset settings for PostgreSQL.
- CI must run a SQLite quality job and a database matrix for MySQL, MariaDB, and PostgreSQL at approved versions.
- Tests that deliberately trigger database constraint violations must handle PostgreSQL transaction aborts safely (for example with nested savepoints) and still exercise the real constraint.
- Portable tests must cover schema, indexes, foreign keys, soft deletes, hierarchy traversal, visibility, search, deletion policies, restore/force delete, transactions, after-commit events, and status counts.
- Verify the approved polymorphic key schema strategy for Integer, UUID, and ULID Commentable and Author keys across all four engines (D-036, OD-010).
- No test may rely on engine-specific SQL behavior unless isolated and documented.
- PHPStan/Larastan must pass at the approved level.
- Laravel Pint must pass.
- `composer validate --strict` must pass.
- Verification status must be recorded with actual CI evidence. Engines without passing evidence must be reported as unverified.
- No compatibility claim may be made without evidence.

## Acceptance Criteria
- [ ] Pest suite passes on SQLite, MySQL, MariaDB, and PostgreSQL in CI with recorded evidence.
- [ ] Migrations run and roll back on all four engines.
- [ ] Portable tests cover schema constraints, hierarchy, visibility, search, deletion, transactions, and events.
- [ ] Integer, UUID, and ULID Commentable and Author key support is verified on all four engines.
- [ ] No hidden engine-specific assumptions remain in production code or tests.
- [ ] Laravel Pint passes.
- [ ] PHPStan/Larastan passes at the approved level.
- [ ] `composer validate --strict` passes.
- [ ] CI workflow and verification status are documented.
- [ ] Any unverified limitation is disclosed honestly.
- [ ] No new features or excluded functionality were added.
- [ ] `docs/DEVELOPMENT_STATUS.md` is updated factually with actual results.

## Constraints
- Use portable queries and schema features.
- Do not add a cache layer or external services.
- Do not claim verification without actual passing evidence.
- Present a planning-only proposal and wait for explicit approval before changing files.

## Required Agent Procedure
1. Inspect the current repository and phase dependencies.
2. Present a planning-only proposal with expected files, risks, commands, tests, and acceptance criteria.
3. Wait for explicit user approval before changing files.
4. Implement only this phase.
5. Execute tests and quality checks; report actual results.
6. Update `docs/DEVELOPMENT_STATUS.md` factually.
7. Stop after this phase and wait for approval. Do not begin Phase 11.
