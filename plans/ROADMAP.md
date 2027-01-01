# Implementation Roadmap

Develop one phase at a time. Every phase requires a planning proposal and explicit user approval before file changes. Do not proceed automatically to the next phase.

The repository currently contains planning documentation only. All phases are `Not Started`.

| Phase | Name | Main output | Dependency |
|---|---|---|---|
| 01 | Foundation & Architecture | Package structure, Composer, Service Provider, Config, architecture and tests foundation | None |
| 02 | Database & Comment Model | Tables, Comment model, statuses, guest author data, Soft Deletes | 01 |
| 03 | Author & Eloquent Integration | Author integration, polymorphic commentable relationships, opening/closing comments | 01–02 |
| 04 | Hierarchy Management | Tree structure, depth, traversal, moving, ordering, deletion policies | 02–03 |
| 05 | Comment Lifecycle & Moderation | Status transitions, visibility, editing, deletion and moderation | 02–04 |
| 06 | Query API | Search, filtering, sorting, pagination, flat/tree results | 02–05 |
| 07 | Abuse Protection | Rate limits, duplicate prevention, reply limits, CAPTCHA integration contract | 02–06 |
| 08 | Events & Transactions | Lifecycle events, veto behavior, transactions and after-commit semantics | 02–07 |
| 09 | Management API | Administrative operations, restoration, force deletion, status counts | 02–08 |
| 10 | Database Compatibility & Quality | MySQL, MariaDB, PostgreSQL, SQLite, CI, Pest, PHPStan, Pint | 01–09 |
| 11 | Documentation & Release | Complete documentation, examples, public API review and release readiness | 01–10 |

## Dependency rationale

- Phase 01 establishes package identity, configuration, provider wiring, and the test/quality foundation.
- Phase 02 establishes the schema and fixed `Comment` model required by all domain phases.
- Phase 03 establishes commentable and author integration, including availability behavior.
- Phase 04 builds hierarchy traversal and deletion policies on the schema and commentable scope.
- Phase 05 builds status transitions, visibility, editing, and author-owned/moderation rules on the hierarchy and author model.
- Phase 06 builds the query API on the lifecycle, visibility, and hierarchy behavior.
- Phase 07 adds abuse protection to the creation path and reply hierarchy.
- Phase 08 adds lifecycle events, veto behavior, and transaction/after-commit semantics across the implemented operations.
- Phase 09 composes existing services into the management API.
- Phase 10 verifies portability and quality across all engines after core behavior exists.
- Phase 11 completes documentation, examples, public API review, and release readiness.

## Explicitly excluded phase topics

Do not add independent phases for caching, media, metadata, or bulk operations. Do not introduce a mandatory cache layer without a demonstrated requirement. Do not add phases for excluded features.

## Phase completion

A phase is complete only when:

- Its own acceptance criteria pass.
- Relevant regression tests pass.
- Required quality checks pass.
- Documentation and `docs/DEVELOPMENT_STATUS.md` are updated factually.
- The user accepts the completion report.

No phase may begin without a planning-only proposal and explicit approval.
