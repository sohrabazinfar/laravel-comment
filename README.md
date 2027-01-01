# Laravel Comment

A standalone Laravel Core package for polymorphic, plain-text comments on any Eloquent model, with nested replies, moderation, configurable authorship, abuse protection, a query API, and lifecycle events.

> **Status: Phase 01 foundation implemented.**
> The package foundation, Composer metadata, minimal service provider, base configuration, public Facade and lightweight Manager, Pest/Testbench test harness, and Pint/PHPStan tooling exist. No comment models, migrations, domain operations, or later phases have been implemented. See [docs/DEVELOPMENT_STATUS.md](docs/DEVELOPMENT_STATUS.md).

## Planned capabilities

- Comments on any Eloquent model through polymorphic relationships.
- Integer, UUID, and ULID primary key support for Commentable and Author models; no integer-only polymorphic schema.
- Plain-text content only, with configurable minimum and maximum length.
- Fixed statuses: `pending`, `approved`, `rejected`, `spam`, `hidden`; configurable initial status.
- Public visibility requiring an approved comment and approved ancestors throughout its hierarchy.
- Editing with `edited_at` and no revision history.
- Adjacency-list nested replies following the hierarchy engineering approach used by Laravel Taxonomy: parent/children, roots, ancestors, descendants, depth, breadcrumbs, moving, reordering, cycle prevention, and configurable maximum depth.
- Deletion policies `restrict` (default), `cascade`, and `promote`, with soft deletes, restore, and force delete.
- Registered authors, guests, and configurable author models without a mandatory `User` model.
- Secure guest comment ownership using a host-generated, host-managed persistent guest identifier received through a package integration mechanism.
- Host-owned authentication, authorization, policies, and permissions.
- Management API for listing, editing, moderating, deleting, restoring, force-deleting, and counting comments, including deleted comments.
- Abuse protection: configurable rate limits, duplicate prevention, reply limits, and an extensible CAPTCHA contract with no mandatory external service.
- Query API: text search, filters, sorting, pagination, and flat/tree result modes.
- Vetoable pre-operation events and after-commit post-operation events.
- Opening and closing comments for individual commentable records. The host stores availability; the package provides an extensible contract or resolver and no dedicated settings table.
- Official database targets: MySQL, MariaDB, PostgreSQL, and SQLite.

## Independence and boundaries

- `laravel-comment` is independent of `laravel-taxonomy` at runtime.
- Commentable and author models may use Integer, UUID, or ULID primary keys.
- Host applications own guest identifier generation/management and comment availability storage.
- No UI, frontend, or mandatory admin routes.
- No authentication or authorization implementation.
- No notifications implementation; host applications use event listeners.
- No mandatory external services or cache layer.

## Explicit exclusions for version one

Reactions, likes, or dislikes; reports or reporting; media and attachments; meta or custom fields; revision history; notifications; authentication or authorization implementation; mandatory external services.

## Proposed package identity

Package identity, namespace, config filename, provider name, facade name, platform baseline, license, and dependency strategy are implemented provisionally in Phase 01 and remain subject to approval in [docs/DECISIONS.md](docs/DECISIONS.md). They follow the conventions of the reference package but are not fully confirmed decisions.

## Documentation

- [Specification](docs/SPECIFICATION.md) — confirmed product requirements, constraints, and exclusions.
- [Architecture](docs/ARCHITECTURE.md) — proposed architecture, boundaries, components, and integration model.
- [Database](docs/DATABASE.md) — proposed schema, relationships, indexes, constraints, and deletion semantics.
- [Public API](docs/PUBLIC_API.md) — proposed developer-facing API, clearly marked as not finalized.
- [Decisions](docs/DECISIONS.md) — confirmed decisions, proposed implementation details, and open decisions.
- [Development status](docs/DEVELOPMENT_STATUS.md) — factual progress tracker; all phases are currently `Not Started`.
- [Roadmap](plans/ROADMAP.md) — the 11 approved phases and their dependencies.
- [AI guide](AI_GUIDE.md) — mandatory agent working rules and phase workflow.

## Development workflow

Work proceeds one approved phase at a time. Every phase requires a planning-only proposal and explicit user approval before file changes. Do not proceed automatically to the next phase. See [AI_GUIDE.md](AI_GUIDE.md) and [plans/ROADMAP.md](plans/ROADMAP.md).

## License

MIT is provisionally declared in `composer.json` for Phase 01 Composer validation and requires explicit approval (OD-029). No release has been published.
