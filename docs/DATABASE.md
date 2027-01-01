# Database Design — Laravel Comment

> **Status: proposed schema.** Confirmed requirements are identified explicitly. Column types, index names, and storage mechanics are implementation proposals that require approval through the relevant phase. Unresolved items are tracked in `docs/DECISIONS.md`.

## Confirmed requirements

- Comments are attached to any Eloquent model through polymorphic relationships.
- Commentable and Author models may use Integer, UUID, or ULID primary keys. The package must not rely on an integer-only polymorphic schema. The exact database schema and compatibility strategy are evaluated and implemented in the relevant phases.
- Content is plain text only; no HTML or Markdown storage.
- Content minimum and maximum length are configurable and validated by the package.
- Comments can be edited; `edited_at` is stored; no revision or edit history is stored.
- Fixed statuses: `pending`, `approved`, `rejected`, `spam`, `hidden`.
- Initial status is configurable.
- Nested comments use an adjacency-list hierarchy.
- Deletion policies are `restrict` (default), `cascade`, and `promote`.
- Soft delete is the default deletion behavior; restore and force delete are supported.
- Restoring a parent does not automatically restore descendants.
- Authors may be registered models or guests; no mandatory `User` model.
- Guest name is required; guest email is optional.
- Secure guest comment ownership is supported. The host application generates and manages a secure, persistent guest identifier; the package provides an integration mechanism to receive and use it.
- IP and User-Agent collection are optional and configurable.
- Comments remain when an author account is deleted.
- Comment availability is stored by the host application; the package provides an extensible contract or resolver and must not introduce a dedicated settings table.
- No reactions, reports, media, metadata, or revision tables are part of version one.

## Supported engines

Proposed official targets, following the reference package: MySQL, MariaDB, PostgreSQL, and SQLite. Final platform confirmation is tracked in OD-002. No engine-specific schema feature should be required without a portable fallback.

## Core entities

Proposed version-one database entities:

1. `comments` — package-owned comment records, including hierarchy, authorship, status, and soft deletes.

Not included:

- No taxonomy tables.
- No revision or edit-history table.
- No metadata or custom-fields table.
- No reactions, likes, dislikes, reports, or media tables.
- No dedicated settings table for comment availability. Availability state is stored by the host application and exposed through an extensible contract or resolver (D-038); do not add a table.

## Proposed `comments` table

| Column | Proposed type | Null | Notes |
|---|---|---|---|
| `id` | `bigIncrements` | No | Primary key. |
| `commentable_type` | `string` | No | Morph type for the commented-on model. |
| `commentable_id` | TBD by OD-010 | No | Must support Integer, UUID, and ULID commentable keys (D-036); exact column strategy is open. |
| `author_type` | `string` | Yes | Morph type for a registered author; `null` for guests. |
| `author_id` | TBD by OD-010 | Yes | Must support Integer, UUID, and ULID author keys (D-036); exact column strategy is open. |
| `guest_name` | `string` | Yes | Required for guest comments; `null` for registered authors. |
| `guest_email` | `string` | Yes | Optional for guests; no verification. |
| `guest_identifier` | TBD by OD-008 | Yes | Proposed storage for the host-generated secure persistent guest identifier; exact column/storage strategy is open. |
| `parent_id` | `unsignedBigInteger` | Yes | Self-reference for adjacency-list hierarchy. |
| `content` | `text` | No | Plain text; length validated in application code. |
| `status` | `string` | No | One of the five fixed statuses; enum cast in the model. DB default proposal: `pending`; configurable initial status is applied by the package. |
| `position` | `unsignedInteger` | No | Sibling ordering position, default `0`. |
| `edited_at` | `timestamp` | Yes | Set when content is edited; no history. |
| `ip_address` | `string(45)` | Yes | Optional collection; supports IPv4 and IPv6. |
| `user_agent` | `text` | Yes | Optional collection; text avoids truncating long agents. |
| `created_at` | `timestamp` | Yes | Laravel timestamp. |
| `updated_at` | `timestamp` | Yes | Laravel timestamp. |
| `deleted_at` | `timestamp` | Yes | Soft delete marker. |

### Confirmed versus proposed

- Confirmed: polymorphic commentable, plain-text content, fixed statuses, `edited_at`, soft deletes, hierarchy parent, guest name/email, secure guest ownership via host-managed persistent identifier, optional IP/User-Agent, author reference, Integer/UUID/ULID key support, host-stored availability without a settings table.
- Proposed: exact column types, `text` for content and user agent, `position` column, DB-level default for status, index set, and constraint strategy.
- Open: exact polymorphic key schema strategy for Integer/UUID/ULID (OD-010), exact guest identifier storage/integration (OD-008), soft-delete configurability (OD-021), and exact availability contract/resolver shape (OD-009).

### Author representation

- Registered author: `author_type` and `author_id` are set; guest fields are `null`.
- Guest author: `author_type` and `author_id` are `null`; `guest_name` is set; `guest_email` is optional; the host-generated guest identifier is received and used through the approved integration mechanism (OD-008).
- Mixed author and guest fields should be rejected by validation unless a decision says otherwise (OD-007).
- No foreign key is defined for `author_id` because authors are polymorphic and author deletion must leave comments intact.
- Author keys may be Integer, UUID, or ULID; the schema strategy is open (OD-010).

### Content constraints

- Content is stored as plain text. Do not store HTML or Markdown.
- Minimum and maximum length validation happens in the package service/model layer, not via engine-specific check constraints.
- Defaults for minimum and maximum length are open (OD-004).

## Relationships

- `Comment` belongs to `commentable` via `morphTo`.
- `Comment` belongs to `author` via `morphTo` (nullable).
- `Comment` belongs to `parent` via `belongsTo(self, 'parent_id')`; the parent relation may resolve soft-deleted parents if approved (OD-017).
- `Comment` has many `children` via `hasMany(self, 'parent_id')`.
- A commentable model has many comments via `morphMany(Comment::class, 'commentable')`.
- An author model may expose comments via a morph-many relation if the host chooses; the package does not require a specific author model.

Ancestors, descendants, depth, and breadcrumbs are computed through traversal, not stored as separate relations or denormalized columns. See `docs/ARCHITECTURE.md`.

## Indexes and constraints (proposed)

### Primary and foreign keys

- Primary key on `id`.
- Self-referencing foreign key `parent_id` references `comments.id` with `restrictOnDelete`.
  - Reason: permanent deletion must remove descendants before ancestors on every supported engine.
  - Deletion policies are enforced by the package service; the foreign key is a safety net.
- No foreign key for `commentable_id` or `author_id` because they are polymorphic.
- No unique constraint on content or author/commentable; duplicate prevention is configurable abuse protection, not a schema invariant.

### Proposed indexes

- `(commentable_type, commentable_id)` — commentable lookups.
- `(commentable_type, commentable_id, status)` — status filtering per commentable.
- `(commentable_type, commentable_id, parent_id)` — children and roots per commentable.
- `(commentable_type, commentable_id, parent_id, position)` — sibling ordering.
- `(author_type, author_id)` — author filtering and author-owned lookups; must support Integer, UUID, and ULID author keys.
- Guest identifier lookup index — proposed, exact columns depend on OD-008/OD-010.
- `(parent_id)` — parent/child traversal and FK support.
- `(status)` — status counts and filters.
- `(deleted_at)` — soft-delete filters.
- `(created_at)` and `(updated_at)` — proposed sorting support; exact composite strategy depends on approved query semantics (OD-015).

Index names and exact ordering must be validated against all four engines in Phase 10.

## Deletion semantics

Confirmed:

- Soft delete is the default deletion behavior.
- Deletion policies are `restrict` (default), `cascade`, and `promote`.
- Restore and force delete are supported.
- Restoring a parent does not automatically restore descendants.

Proposed semantics, following the reference package's hierarchy approach and pending OD-017:

- `restrict`: prevent deletion while direct children exist. Proposal: consider all direct children, including soft-deleted ones.
- `cascade`:
  - Soft delete: soft-delete active descendants and keep already-trashed descendants trashed.
  - Force delete: permanently delete the full subtree, including soft-deleted descendants, in descendant-first order.
- `promote`: reparent all direct children to the deleted comment's parent before deleting the comment. Proposal: include soft-deleted children.
- Restore restores only the targeted comment. Descendants are not restored automatically.
- Proposal: restore is allowed even when the parent remains soft-deleted.
- Multi-step deletion, promotion, cascade, and force cascade run in database transactions and roll back fully on failure.
- Direct Eloquent `delete()`/`forceDelete()` calls bypass package deletion policies; use the package deletion service.
- Deleting a comment never deletes the commentable model or the author model.

Open deletion questions:

- Whether `restrict` and `promote` consider soft-deleted children (OD-017).
- Whether force cascade includes trashed descendants (OD-017).
- Whether author-owned deletion obeys the configured child deletion policy (OD-017).
- Whether a comment can be moved across commentables (OD-023).
- What happens to comments when the commentable record is deleted (OD-026).

## Visibility and query implications

- Public visibility requires the comment to be `approved` and every ancestor to be approved and present.
- Visibility is computed from the ancestor chain; no denormalized visibility column is proposed.
- Parent status changes do not cascade to child statuses.
- Queries for public display must apply the visibility rule; whether that is the default query behavior is open (OD-012).
- Tree traversal and visibility checks rely on the commentable/parent/status indexes. No cache layer is included in version one.

## Comment availability

- Availability is per commentable record.
- Existing comments remain visible and manageable when commenting is closed.
- The host application is responsible for storing whether comments are open or closed for each Commentable record.
- The package provides an extensible contract or resolver to check comment availability.
- The package must not introduce a dedicated settings table for this purpose (D-038).
- Exact contract/resolver shape, default behavior when none is configured, and whether closing blocks replies are open (OD-009, OD-028).

## Migrations

- Migrations must be reversible where feasible.
- Use portable Laravel schema builder features compatible with MySQL, MariaDB, PostgreSQL, and SQLite.
- The schema must support Integer, UUID, and ULID primary keys for Commentable and Author models without relying on an integer-only polymorphic schema (D-036). The exact portable schema strategy must be evaluated and approved in Phase 02 (OD-010).
- Do not require recursive CTEs, window functions, partial indexes, or engine-specific hierarchy extensions.
- Do not use unsupported column/index features without a fallback.
- The package migration is registered by the service provider; publishing/running behavior is defined in the Phase 02 proposal. Phase 01 creates no migrations.

## Database compatibility status

No database has been exercised yet. This repository contains planning documentation only. Compatibility with MySQL, MariaDB, PostgreSQL, and SQLite must be verified in Phase 10 with recorded CI evidence. Do not claim compatibility without that evidence.
