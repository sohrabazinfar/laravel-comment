# Phase 09 — Management API

## Objective
Deliver the management API within the approved scope: administrative operations, restoration, force deletion, and status counts, with no UI or authorization implementation.

## Prerequisites
Read `AI_GUIDE.md`, `docs/SPECIFICATION.md`, `docs/ARCHITECTURE.md`, `docs/DATABASE.md`, `docs/PUBLIC_API.md`, `docs/DECISIONS.md`, and `plans/ROADMAP.md`.

Phases 01–08 must be complete. Management API details (OD-019) and bulk-operation scope (OD-027) must be approved before implementation.

## Scope
- Implement management API operations for listing, editing, moderating, deleting, restoring, and force-deleting comments.
- Implement listing of deleted comments.
- Implement counting comments by status.
- Implement management of hierarchy and replies through existing hierarchy/deletion services.
- Extend the existing facade/manager created in Phase 01 and extended in Phase 06 with management operations; do not create a second facade or duplicate entry point.
- Add tests for management listing, deletion listing, restoration, force deletion, status counts, moderation, and hierarchy management.

## Out of Scope
- No management UI, admin routes, controllers, or views.
- No authentication or authorization implementation; host applications authorize management access.
- No notifications, cache layer, or excluded features.
- No new domain rules or new event types.
- No bulk operations unless explicitly approved in OD-027.
- No changes to author-owned rules or lifecycle semantics beyond composing existing services.

## Detailed Requirements
- Management operations must be exposed through the existing facade/manager created in Phase 01 and extended in Phase 06. Do not create a second facade or duplicate public entry point.
- Management listing must support filters by status, author, commentable model/record, parent, and text search, plus pagination, using the Phase 06 query API. Commentable and author filters must support Integer, UUID, and ULID keys (D-036).
- Deleted comments must be listable using `withTrashed()`/`onlyTrashed()` behavior.
- Status counts must be accurate and scoped according to OD-019.
- Management editing and moderation may operate on comments regardless of author status rules, subject to host authorization.
- Deletion, restore, and force delete must delegate to the deletion service so deletion policies, transactions, and events are preserved.
- Hierarchy and reply management must delegate to the hierarchy/deletion services so cycle prevention, depth limits, ordering, and transactions are preserved.
- Management operations must emit the same lifecycle events as the underlying services unless OD-018 says otherwise.
- Management operations must not bypass validation or abuse rules where those rules are approved to apply.
- No authentication or authorization checks are implemented in the package; document clearly that the host must gate management access.
- No new business rules or duplicated logic may be introduced.

## Acceptance Criteria
- [ ] Management operations are exposed through the existing facade/manager created in Phase 01 and extended in Phase 06; no second facade or duplicate entry point exists.
- [ ] Management API lists comments with approved filters and pagination, including Integer, UUID, and ULID commentable/author keys.
- [ ] Deleted comments can be listed.
- [ ] Comments can be counted by status according to the approved scope.
- [ ] Management can edit and moderate comments regardless of status.
- [ ] Restore and force delete delegate to the deletion service and obey deletion policies.
- [ ] Hierarchy and reply management delegates to existing services and preserves hierarchy rules.
- [ ] Management operations emit the approved lifecycle events through the underlying services.
- [ ] No management UI, routes, or controllers exist.
- [ ] Documentation states that host applications own management authorization.
- [ ] Pest tests cover management listing, deleted listing, counts, restore, force delete, moderation, and hierarchy management.
- [ ] No bulk operations, auth, UI, notifications, or excluded features were added unless approved.
- [ ] `docs/DEVELOPMENT_STATUS.md` is updated factually with actual results.

## Constraints
- No UI, admin routes, or controllers.
- No authentication or authorization implementation.
- No new business rules; delegate to existing services.
- No bulk operations unless approved.
- Present a planning-only proposal and wait for explicit approval before changing files.

## Required Agent Procedure
1. Inspect the current repository and phase dependencies.
2. Present a planning-only proposal with expected files, risks, commands, tests, and acceptance criteria.
3. Wait for explicit user approval before changing files.
4. Implement only this phase.
5. Execute tests and quality checks; report actual results.
6. Update `docs/DEVELOPMENT_STATUS.md` factually.
7. Stop after this phase and wait for approval. Do not begin Phase 10.
