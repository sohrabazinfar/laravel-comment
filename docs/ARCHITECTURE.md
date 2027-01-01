# Architecture — Laravel Comment

> **Status: proposed architecture.** No code exists yet. This document describes the intended design and separates confirmed boundaries from proposals that still require approval. Unresolved items are tracked in `docs/DECISIONS.md`.

## Architectural style

Use a pragmatic service-oriented Laravel package architecture. Do not introduce Clean Architecture, DDD layers, CQRS, event sourcing, or a separate domain framework.

Prefer Laravel and Eloquent native capabilities. Add an abstraction only when it solves a concrete problem. Do not invent unnecessary layers or services.

## Package boundaries

### Package owns

- The package-owned `Comment` Eloquent model and its status enum.
- The comments database migration and schema.
- Comment creation, editing, lifecycle, moderation, and deletion rules.
- Adjacency-list hierarchy traversal, moving, reordering, and deletion policies.
- Query API integration through an Eloquent builder.
- Author resolution contracts and guest/registered author handling.
- Abuse protection checks and the CAPTCHA contract.
- Lifecycle events and transaction semantics.
- Configuration, boot-time validation, and package service provider wiring.
- Management API services/facade operations (no UI or routes).

### Host application owns

- Authentication, authorization, policies, permissions, and access control for every operation.
- The `User` model or any author model, and author name resolution implementation.
- Generation and management of a secure, persistent guest identifier for guest comment ownership.
- Commentable models and their persistence, including Integer, UUID, and ULID primary keys.
- Storage of whether comments are open or closed for each Commentable record.
- CAPTCHA driver implementation and external service configuration.
- Notification implementation through event listeners.
- UI, frontend, routes, controllers, and admin panels.
- IP/User-Agent capture source and privacy/retention policy (subject to OD-020).
- Cleanup or handling of comments when a commentable record is deleted (subject to OD-026).

### Explicitly not owned

- No dependency on `laravel-taxonomy`.
- No UI, frontend, or mandatory admin routes.
- No authentication or authorization implementation.
- No notifications implementation.
- No reactions, reports, media, metadata, or revision history.
- No mandatory external services or cache layer.

## Proposed source organization

```text
src/
├── Builders/
│   └── CommentBuilder.php
├── Concerns/
│   └── HasComments.php
├── Contracts/
│   ├── Commentable.php
│   ├── CommentAuthor.php
│   ├── CaptchaVerifier.php
│   └── GuestIdentityResolver.php   # proposed; exact shape open (OD-008)
├── Enums/
│   └── CommentStatus.php
├── Events/
│   ├── Concerns/
│   │   └── CancelsOperation.php
│   ├── CommentCreating.php
│   ├── CommentCreated.php
│   ├── CommentUpdating.php
│   ├── CommentUpdated.php
│   ├── CommentDeleting.php
│   ├── CommentDeleted.php
│   ├── ParentChanged.php
│   ├── StatusChanged.php
│   └── Reordered.php
├── Exceptions/
├── Facades/
│   └── Comment.php
├── Models/
│   └── Comment.php
├── Services/
│   ├── CommentService.php
│   ├── CommentLifecycleService.php
│   ├── CommentHierarchyService.php
│   ├── CommentDeletionService.php
│   ├── CommentQueryService.php
│   ├── CommentAbuseService.php
│   └── CommentManager.php
├── Support/
│   └── ConfigValidator.php
└── CommentServiceProvider.php
```

This tree is a proposal, not a mandate. Create only directories and classes that are needed. Final names, namespaces, and signatures require approval (OD-001 and the relevant phase proposal). Phase 01 creates only the minimal foundation files and no placeholder classes or speculative abstractions. The public Facade and lightweight Manager are part of the Phase 01 foundation (D-044); Phase 06 extends them with the query API and Phase 09 extends them with management operations.

## Component responsibilities

- `Models/Comment`: fixed internal Eloquent model. Not replaceable through configuration. Holds casts, relationships, soft deletes, and status enum casting. Supports Integer, UUID, and ULID commentable and author keys through the approved schema strategy.
- `Enums/CommentStatus`: finite status values `pending`, `approved`, `rejected`, `spam`, `hidden`.
- `Concerns/HasComments`: optional commentable model trait providing a `comments()` polymorphic relation and convenience entry points. Whether the contract/trait is mandatory is open (OD-022).
- `Contracts/Commentable`: optional contract for commentable models, including availability behavior if approved. Availability is host-stored and exposed through an extensible contract or resolver; no package settings table is allowed (D-038). Exact shape is open (OD-009).
- `Contracts/CommentAuthor`: resolves the author's current display name and identifies author models. Author models may use Integer, UUID, or ULID keys (OD-007).
- `Contracts/GuestIdentityResolver`: proposed integration mechanism for receiving and using the host-generated secure persistent guest identifier (D-037). Exact contract/resolver shape is open (OD-008).
- `Contracts/CaptchaVerifier`: host-implemented CAPTCHA driver contract (OD-016).
- `Services/CommentService`: creation, lookup, and update orchestration; validation; initial status; abuse hooks; transactions.
- `Services/CommentLifecycleService`: status transitions, moderation operations, visibility rule, editing, and author-owned rules.
- `Services/CommentHierarchyService`: adjacency-list traversal, depth, breadcrumbs, move, reorder, cycle prevention, and maximum-depth enforcement.
- `Services/CommentDeletionService`: deletion policies `restrict`, `cascade`, and `promote`; soft delete, restore, and force delete.
- `Services/CommentQueryService`: query entry points and builder coordination; no duplicated traversal engine.
- `Services/CommentAbuseService`: rate limits, duplicate prevention, reply limits, and CAPTCHA invocation.
- `Services/CommentManager`: thin facade delegator with no domain logic. Created in Phase 01; extended by later phases.
- `Builders/CommentBuilder`: extends Eloquent's `Builder` so global scopes, soft deletes, pagination, and native Eloquent methods remain available.
- `Events/*`: lifecycle events following the Taxonomy event architecture.
- `Exceptions/*`: configuration, domain, abuse, hierarchy, and operation exceptions.
- `Support/ConfigValidator`: validates configuration during application boot.
- `CommentServiceProvider`: config merge/publish, migrations registration, bindings, boot validation, and package bootstrapping. No listeners and no routes. Phase 01 provides only minimal provider/config bootstrapping; later phases add their own registrations and domain validation.

## Dependency direction

- Facade and model trait delegate to services.
- Services coordinate Eloquent models, validation, transactions, events, and abuse checks.
- Query builder uses Eloquent/database facilities and delegates traversal to the hierarchy service.
- Services must not depend on the facade or HTTP layer.
- Avoid circular dependencies and scattered service-locator usage.
- No duplicated business rules between facade, trait, query builder, and services.

## Integration model

### Commentable models

- Comments are attached through a polymorphic relation (`commentable_type`, `commentable_id`).
- A host model may use the package trait to expose `comments()` and convenience methods.
- The package does not require a specific commentable model class.
- Commentable models may use Integer, UUID, or ULID primary keys. The package must not rely on an integer-only polymorphic schema; the exact schema strategy is open (OD-010).
- Whether a contract is required and whether commentable models are allowlisted is open (OD-022).

### Authors

- Comments may reference a registered author through nullable polymorphic columns and/or guest fields.
- No mandatory `User` model.
- Author models may use Integer, UUID, or ULID primary keys. The package must not rely on an integer-only polymorphic schema; the exact schema strategy is open (OD-010).
- Author display name is resolved from the current author record through a contract; no registered-author name snapshot is stored.
- Guest name is stored because guests have no account.
- Secure guest comment ownership is supported: the host application generates and manages a secure, persistent guest identifier, and the package provides an integration mechanism to receive and use it. The exact integration API and storage are open (OD-008).
- Comments remain when an author account is deleted; the author relation resolves to `null`.
- Host applications display `Deleted User` when the author is unavailable.
- Exact author configuration and contract shape are open (OD-007).

### Comment availability

- Opening and closing comments is a per-commentable-record capability.
- Existing comments remain visible and manageable when closed.
- The host application stores whether comments are open or closed for each Commentable record.
- The package provides an extensible contract or resolver to check comment availability.
- The package must not introduce a dedicated settings table for this purpose (D-038).
- Exact contract/resolver shape, default behavior when none is configured, and whether closing blocks replies are open (OD-009, OD-028).

### CAPTCHA

- CAPTCHA is an extensible contract/driver with no mandatory external service.
- The host binds a driver implementation; the package invokes it during comment creation when configured.
- Exact contract shape, invocation point, and failure behavior are open (OD-016).

### Events and listeners

- The package dispatches lifecycle events.
- Host applications register listeners with Laravel's normal event dispatcher.
- The package ships no listeners and does not replace Eloquent model events.
- Notifications are out of scope; hosts implement them via listeners.

## Hierarchy model

Follow the actual engineering approach used by Laravel Taxonomy:

- Single-parent adjacency list through nullable `parent_id`.
- Multiple roots are allowed.
- Roots have depth `0`.
- Ancestors, descendants, breadcrumbs, and depth are computed with iterative PHP traversal over portable queries (`where`, `whereIn`, `whereNull`, `orderBy`).
- No recursive CTEs, window functions, nested sets, or closure tables.
- Descendant traversal is depth-first pre-order with siblings ordered by `position` then `id`.
- Breadcrumbs are root-to-self inclusive.
- Ordering is scoped to the commentable and parent. Roots are ordered by the same rules.
- Positions are normalized to `0..n-1` after moves and reorders.
- Moving and reordering prevent cycles and enforce maximum depth.
- Parent and child must belong to the same commentable unless cross-commentable moves are approved (OD-023).
- Deletion policies live in the deletion service; traversal lives in the hierarchy service.
- Multi-step hierarchy mutations run in database transactions.

## Visibility model

- A comment is publicly visible only when its own status is `approved` and every ancestor in its hierarchy is approved and present.
- Changing a parent's status does not change child statuses.
- Visibility is evaluated dynamically from the ancestor chain, not stored as a denormalized flag.
- Soft-deleted ancestors make descendants non-publicly-visible unless a decision says otherwise (OD-012).
- Whether general queries default to public visibility is open (OD-012).

## Deletion model

- Soft delete is the default deletion behavior.
- Deletion policies: `restrict` (default), `cascade`, `promote`.
- `restrict` blocks deletion while direct children exist.
- `cascade` soft-deletes active descendants; force delete removes the full subtree, including trashed descendants (proposed; OD-017).
- `promote` reparents direct children to the deleted comment's parent.
- Restore restores only the explicitly targeted comment; descendants are not automatically restored.
- Parent foreign key uses `restrictOnDelete` so permanent deletion removes descendants before ancestors on every engine.
- Deletion operations run transactionally.
- Exact treatment of soft-deleted children under `restrict`/`promote`, restore with a trashed parent, and author deletion policy are open (OD-017).

## Query model

- `CommentBuilder` extends Eloquent's `Builder`.
- General queries are unordered unless the caller orders them.
- Supported filters and operations are defined in `docs/PUBLIC_API.md`.
- Text search uses portable database queries; no external search engine.
- Tree result mode reuses the hierarchy service traversal; no second traversal engine.
- Flat and tree modes, pagination, and sorting semantics are open (OD-013, OD-014, OD-015).

## Abuse protection model

- Abuse checks run during comment creation (and reply creation where applicable).
- Rate limits are configurable per author and time period. Guest identity uses the host-provided secure persistent guest identifier.
- Duplicate prevention and reply limits are configurable.
- CAPTCHA is invoked through the host-provided contract.
- Storage mechanism for rate limits, guest rate-limit keying, duplicate definition, and reply-limit definition are open (OD-016).

## Extensibility

- Use Laravel's normal container, contracts where genuinely needed, and documented events.
- Do not add a generic plugin system, arbitrary extension registry, or custom event framework.
- Keep excluded features out of version one; do not add placeholder tables, routes, or APIs for them.

## Risks and unresolved architecture

The following must be resolved before the dependent phase is implemented:

- Exact schema strategy for Integer, UUID, and ULID polymorphic keys (OD-010). Support for all three key types is confirmed (D-036); the column/index/migration strategy is not.
- Exact availability contract/resolver shape and default behavior (OD-009). Host-owned storage, extensible contract/resolver, and no settings table are confirmed (D-038).
- Author model configuration and current-name resolution (OD-007).
- Exact guest identifier integration API and storage, plus author-owned operation API (OD-008). Secure host-managed guest ownership is confirmed (D-037).
- Guest rate-limit keying using the host-provided guest identifier (OD-016).
- Commentable record deletion behavior (OD-026).
- Default query visibility and management separation (OD-012).
- Status transition rules (OD-011).
- Event list and payloads (OD-018).
- Search, tree mode, sorting, and pagination semantics (OD-013, OD-014, OD-015).
- Deletion edge cases and cross-commentable moves (OD-017, OD-023).
- Platform baseline and package identity (OD-001, OD-002).

Performance risk: public visibility requires ancestor status checks. Without a cache layer in version one, tree and visibility queries may require iterative traversal. Indexes must support commentable, parent, status, and sorting access paths. Mixed Integer, UUID, and ULID polymorphic keys require an approved portable schema and index strategy across all four engines. Do not introduce caching without an approved demonstrated requirement.
