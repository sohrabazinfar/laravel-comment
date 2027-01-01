# AI Development Guide — Laravel Comment

## Mission
Develop `laravel-comment` as a standalone Laravel Core package for polymorphic, plain-text comments on any Eloquent model, including nested replies, moderation, authorship, abuse protection, queries, and lifecycle events.

This repository is currently in a **planning-only** state. It contains documentation only. No PHP source, migrations, Composer runtime configuration, tests, or releases exist yet.

The approved requirements are in `docs/SPECIFICATION.md`. Architecture constraints are in `docs/ARCHITECTURE.md`; database requirements and proposals are in `docs/DATABASE.md`; public API expectations are in `docs/PUBLIC_API.md`; decisions are recorded in `docs/DECISIONS.md`; execution order is in `plans/ROADMAP.md`.

These documents are the source of truth. Read them before starting work. Where a document marks something as proposed or open, do not treat it as approved.

## Mandatory operating rules
1. Inspect the repository before changing anything. Never assume it matches an earlier report.
2. Work on **one approved phase at a time**. Never proceed to another phase automatically.
3. At the start of a phase, present a planning-only implementation proposal: objective, files expected to change, approach, risks, tests, and acceptance criteria.
4. Do not create, modify, move, or delete files until the user explicitly approves that phase's proposal.
5. Wait for explicit approval before making changes. Approval for one phase is not approval for another.
6. Implement only the approved phase. Do not add features, dependencies, abstractions, refactors, or configuration outside its scope.
7. Run the relevant tests and quality checks for the phase and relevant regression tests. Never claim a test, command, migration, or quality check passed unless it was actually executed successfully.
8. Update `docs/DEVELOPMENT_STATUS.md` honestly and factually after work. Never claim implementation or tests that do not exist.
9. Update `docs/DECISIONS.md` only when a genuinely new decision has been approved. Record unresolved questions as open decisions; never silently turn assumptions into confirmed decisions.
10. Report changed files, commands actually run, verification results, known limitations, and the next phase proposal. Then stop and wait for approval.
11. Never implement features outside the approved phase. Never implement excluded features.
12. Do not reopen approved decisions. Raise an issue only when a concrete contradiction, data-integrity risk, or technical impossibility is found.
13. Resolve ordinary implementation details with the simplest maintainable Laravel convention. Ask the user only when a decision changes public behavior, compatibility, persisted data, or approved scope.
14. Do not repeatedly rewrite documentation or perform open-ended remediation. A phase is complete when its stated acceptance criteria pass.
15. Keep the package independent of `laravel-taxonomy` at runtime. Do not add CMS-specific assumptions, authentication, authorization, UI, routes, or excluded features.
16. Keep the implementation compatible with the platform baseline approved in `docs/DECISIONS.md` (currently proposed; see OD-002).

## Phase workflow
For each phase:
1. Read its `plans/phases/PHASE_XX_*.md` file and all referenced specifications and decisions.
2. Inspect the current repository state; do not assume it matches an earlier report.
3. Provide a planning-only response and wait for explicit approval.
4. Implement only the approved scope.
5. Run the phase tests and relevant regression tests.
6. Run the approved quality checks (formatting, static analysis, Composer validation as applicable).
7. Update `docs/DEVELOPMENT_STATUS.md` with factual progress and actual results.
8. Update `docs/DECISIONS.md` only if a new decision was approved.
9. Report files created/modified, commands run, results, limitations, and the next phase proposal.
10. Stop and wait for approval. Do not start the next phase automatically.

## Phase status rules
Use only these statuses in `docs/DEVELOPMENT_STATUS.md`:
- `Not Started`
- `Planned`
- `In Progress`
- `Blocked`
- `Complete`

Do not mark a phase `Complete` until every acceptance criterion is met and required tests have actually passed. If a required database engine or external capability is unavailable, report the limitation and do not imply compatibility was verified.

## Change control
If a requirement appears ambiguous:
- First search the specification, architecture, public API, database document, and decision log.
- If the detail is already settled, follow it.
- If it is an implementation detail with no public behavioral impact, choose the simplest safe implementation and document it briefly.
- If it changes approved behavior, persisted data, compatibility, or scope, stop and ask one focused question with the exact conflict and the smallest viable options.

Do not create a new architecture or scope document without approval. Keep the existing documents authoritative.

## Quality requirements
- Pest tests for public behavior and domain invariants.
- Laravel Pint formatting.
- PHPStan/Larastan analysis at the level approved for the package.
- CI coverage for the approved database engines: MySQL, MariaDB, PostgreSQL, and SQLite.
- No unsupported claims in README or docs.
- No hidden database-specific assumptions.
- No mandatory external services.
- No mandatory cache layer without a demonstrated requirement.

## Initial instruction
The repository is initialized with planning and specification documentation only. Do not begin Phase 01 implementation now. When asked to start, begin with Phase 01 only: perform a repository assessment and provide a planning-only implementation proposal. Do not modify files until the user explicitly approves that proposal.
