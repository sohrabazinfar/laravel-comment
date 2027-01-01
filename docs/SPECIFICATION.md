# Product Specification — Laravel Comment

## 1. Product purpose

`laravel-comment` is a standalone Laravel Core package that adds polymorphic, plain-text comments to any Eloquent model. It supports nested replies, moderation, configurable authorship, abuse protection, a query API, and lifecycle events.

The package must work in arbitrary Laravel applications and must not assume a CMS, a specific content model, or a specific authentication system. It is completely independent of `laravel-taxonomy` at runtime.

This document records **confirmed product requirements**. Implementation proposals and unresolved questions are recorded separately in `docs/DECISIONS.md` and must not be treated as confirmed requirements.

## 2. Platform and package boundaries

Confirmed boundaries:

- Standalone Laravel Core package.
- Supports comments on any Eloquent model through polymorphic relationships.
- Supports Integer, UUID, and ULID primary keys for both Commentable and Author models. The package must not rely on an integer-only polymorphic schema. The exact database schema and compatibility strategy are evaluated and implemented in the relevant phases.
- No dependency on `laravel-taxonomy`.
- No UI, frontend, or mandatory admin routes.
- No authentication or authorization implementation. The host application owns authentication, authorization, policies, and permissions.
- Prefer Laravel and Eloquent native capabilities.
- Avoid unnecessary external dependencies.
- No mandatory cache layer without a demonstrated requirement.

Platform versions and quality tooling are proposed in `docs/DECISIONS.md` (OD-002) and are not yet confirmed.

## 3. Comments

Confirmed requirements:

- Content is **plain text only**. No HTML or Markdown storage.
- Minimum and maximum content length are configurable.
- Comments can be edited.
- Editing stores `edited_at`.
- No revision or edit history is stored.
- Statuses are fixed: `pending`, `approved`, `rejected`, `spam`, `hidden`.
- The initial status is configurable.
- Public visibility requires an approved comment **and approved ancestors throughout its hierarchy**.
- Changing a parent's status does not automatically change child statuses.

Defaults for content length, initial status, and status transition rules are not specified in the confirmed requirements; see `docs/DECISIONS.md`.

## 4. Hierarchy

Confirmed requirements:

- Nested comments and replies are supported.
- Maximum depth is configurable.
- The hierarchy follows the actual hierarchy engineering approach used by Laravel Taxonomy.
- The hierarchy uses an adjacency-list approach.
- Supported operations include parent/children, roots, ancestors, descendants, depth, breadcrumbs, moving, and reordering.
- Circular hierarchy is prevented.
- Transactional operations are used where required.
- Deletion policies are `restrict`, `cascade`, and `promote`.
- The default deletion policy is `restrict`.
- Soft delete is the default deletion behavior.
- Restore and force delete are supported.
- Restoring a parent does not automatically restore descendants.

## 5. Authors

Confirmed requirements:

- No mandatory `User` model.
- Supports registered users, guests, and configurable author models.
- Guest commenting is configurable.
- Guest name is required.
- Guest email is optional.
- No email verification.
- Secure guest comment ownership is supported. The host application is responsible for generating and managing a secure, persistent guest identifier. The package provides an integration mechanism to receive and use this identifier.
- IP and User-Agent collection are optional and configurable.
- The author's current name is displayed, not a stored name snapshot.
- If an author account is deleted, comments remain.
- The host application can display the label `Deleted User` for an unavailable author.

How author models are configured, how current author names are resolved, and the exact guest identifier integration API are unresolved; guest ownership responsibility is confirmed. See `docs/DECISIONS.md`.

## 6. Author-owned operations

Confirmed requirements:

- Authors may edit their own comments only while status is `pending`.
- Authors may delete their own comments only while status is `pending`.
- These are package behavior rules, not a replacement for host authorization.
- The host application remains responsible for deciding who is allowed to perform operations.

Guest ownership is confirmed: the host application generates and manages a secure, persistent guest identifier, and the package provides an integration mechanism to receive and use it. The exact author-owned operation API and guest identifier integration shape are unresolved; see `docs/DECISIONS.md`.

## 7. Moderation and management

Confirmed requirements:

- A management API supports listing, editing, moderating, deleting, restoring, and force-deleting comments.
- Deleted comments can be listed.
- Comments can be counted by status.
- Hierarchy and replies can be managed.
- There is no management UI.

The management API is a package service/facade capability, not routes or controllers. Host applications remain responsible for authorization.

## 8. Abuse protection

Confirmed requirements:

- Rate limiting is configurable.
- Limits are configurable per author and time period.
- Duplicate comment prevention is supported.
- Reply limits are configurable.
- CAPTCHA integration uses an extensible contract/driver.
- No mandatory CAPTCHA service dependency.

Exact rate-limit storage, guest rate-limit identity using the host-provided guest identifier, duplicate definition, reply-limit definition, CAPTCHA contract shape, and defaults are unresolved; see `docs/DECISIONS.md`.

## 9. Events and transactions

Confirmed requirements:

- Events follow Laravel Taxonomy's actual event architecture and conventions.
- Event naming, cancellation behavior, payloads, dispatch timing, transaction semantics, and after-commit behavior must be adapted to Comment rather than copied blindly.
- Notifications are explicitly out of scope.
- Host applications implement notifications through event listeners.

The exact event list, payloads, and whether particular operations emit events are recorded as open decisions; see `docs/DECISIONS.md`.

## 10. Query API

Confirmed requirements:

- Text search.
- Filters by status, author, commentable model/record, and parent.
- Sorting by `created_at` and `updated_at`.
- Pagination.
- Flat and tree result modes.
- No external search engine.

Search semantics, tree-mode shape, pagination in tree mode, and default visibility behavior are unresolved; see `docs/DECISIONS.md`.

## 11. Comment availability

Confirmed requirements:

- The package supports opening and closing comments for individual commentable records.
- Existing comments remain visible and manageable when commenting is closed.
- The host application is responsible for storing whether comments are open or closed for each Commentable record.
- The package provides an extensible contract or resolver to check comment availability.
- The package must not introduce a dedicated settings table for this purpose.

The exact contract/resolver shape, default behavior when no resolver is configured, and whether closing blocks replies are unresolved; see `docs/DECISIONS.md`.

## 12. Explicit exclusions for version one

Do not include:

- Reactions, likes, or dislikes.
- Reports or a reporting system.
- Media and attachments.
- Meta or custom fields.
- Revision history.
- Notifications.
- Authentication or authorization implementation.
- Mandatory external services.

Keep the architecture extensible where reasonable without implementing these excluded features.

## 13. Definition of done

The package is production-ready only when:

- Approved requirements for all 11 phases are implemented.
- Public APIs are documented and match actual behavior.
- Domain and data-integrity rules are tested.
- All four approved database engines are tested with recorded evidence.
- Static analysis and formatting pass.
- Documentation discloses limitations honestly.
- No known critical issue remains.
- No excluded feature or unapproved scope has been added.
