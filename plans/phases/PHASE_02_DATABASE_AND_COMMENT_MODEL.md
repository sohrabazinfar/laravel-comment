# Phase 02 — Database & Comment Model

## Objective
Deliver the database schema and fixed `Comment` model within the approved scope: tables, model, fixed statuses, guest author data, and Soft Deletes.

## Prerequisites
Read `AI_GUIDE.md`, `docs/SPECIFICATION.md`, `docs/ARCHITECTURE.md`, `docs/DATABASE.md`, `docs/PUBLIC_API.md`, `docs/DECISIONS.md`, and `plans/ROADMAP.md`.

Phase 01 must be complete. Schema-affecting open decisions must be approved before implementation: polymorphic key type (OD-010), soft-delete configurability (OD-021), initial status default (OD-003), content length defaults (OD-004), and any schema details in OD-007/OD-017/OD-026.

## Scope
- Design and implement the portable `comments` migration from `docs/DATABASE.md`.
- Implement the fixed internal `Comment` Eloquent model.
- Implement the `CommentStatus` enum with the five fixed statuses.
- Implement casts, SoftDeletes, and relationships: commentable, author, parent, children.
- Implement guest author data fields and nullable registered-author morph fields.
- Implement optional IP/User-Agent columns and `edited_at`.
- Implement basic persistence service operations: create, find, findOrFail, update.
- Implement content length validation and configurable initial status.
- Register package migrations through the service provider.
- Add migration, model, and basic persistence tests.

## Out of Scope
- No author model contracts, availability behavior, or commentable integration beyond basic relationships (Phase 03).
- No hierarchy traversal, depth, moving, reordering, or deletion policies (Phase 04).
- No status transitions, visibility, moderation, editing rules, or author-owned rules (Phase 05).
- No query builder or tree modes (Phase 06).
- No abuse protection (Phase 07).
- No events or transaction event semantics (Phase 08).
- No management API (Phase 09).
- No revisions, metadata, reactions, reports, media, notifications, UI, auth, or routes.

## Detailed Requirements
- The `comments` table must include the approved columns from `docs/DATABASE.md`, with portable types, indexes, and a nullable self-referencing `parent_id` foreign key with `restrictOnDelete`.
- Content is plain text; no HTML or Markdown storage.
- Statuses must be exactly `pending`, `approved`, `rejected`, `spam`, `hidden`; invalid statuses are rejected.
- The initial status must come from configuration and be validated.
- Content minimum and maximum length must be configurable and validated on create and update.
- Guest name is required when the comment is a guest comment; guest email is optional; no email verification.
- Registered author fields are nullable polymorphic columns; no foreign key to an author table.
- IP address and User-Agent columns are nullable and only populated when collection is enabled.
- `edited_at` is nullable; no revision table or history is stored.
- SoftDeletes must work: soft delete, restore, force delete, withTrashed, onlyTrashed.
- The `Comment` model is fixed and must not be replaceable through configuration.
- Basic persistence must not implement hierarchy validation, visibility, moderation transitions, abuse checks, or events; those belong to later phases.
- Migrations must be reversible where feasible and compatible with the four approved engines.

## Acceptance Criteria
- [ ] Migrations run and roll back successfully on the local supported engine.
- [ ] `comments` columns, indexes, and the `parent_id` foreign key match the approved schema.
- [ ] `CommentStatus` contains exactly the five fixed statuses and invalid values are rejected.
- [ ] `Comment` model supports SoftDeletes, casts, and commentable/author/parent/children relationships.
- [ ] Guest name/email fields and registered-author morph fields behave as specified.
- [ ] Optional IP/User-Agent columns are nullable and not populated when collection is disabled.
- [ ] Basic create/find/update operations validate content length and apply the configured initial status.
- [ ] Pest tests cover migration, model, enum, soft deletes, and basic persistence.
- [ ] No hierarchy, lifecycle moderation, query builder, abuse, events, or management functionality was added.
- [ ] `docs/DEVELOPMENT_STATUS.md` is updated factually with actual results.

## Constraints
- Use portable Laravel schema features; no engine-specific features without a fallback.
- Do not require recursive CTEs or hierarchy extensions.
- Do not add revision, metadata, report, reaction, media, or settings tables.
- Do not implement authentication or authorization.
- Do not add a dependency on `laravel-taxonomy`.
- Polymorphic key type must follow the approved OD-010 decision.
- Present a planning-only proposal and wait for explicit approval before changing files.

## Required Agent Procedure
1. Inspect the current repository and phase dependencies.
2. Present a planning-only proposal with expected files, risks, commands, tests, and acceptance criteria.
3. Wait for explicit user approval before changing files.
4. Implement only this phase.
5. Execute tests and quality checks; report actual results.
6. Update `docs/DEVELOPMENT_STATUS.md` factually.
7. Stop after this phase and wait for approval. Do not begin Phase 03.
