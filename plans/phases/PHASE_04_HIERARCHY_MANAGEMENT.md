# Phase 04 — Hierarchy Management

## Objective
Deliver hierarchy management within the approved scope: tree structure, depth, traversal, moving, ordering, and deletion policies, following the Laravel Taxonomy hierarchy engineering approach.

## Prerequisites
Read `AI_GUIDE.md`, `docs/SPECIFICATION.md`, `docs/ARCHITECTURE.md`, `docs/DATABASE.md`, `docs/PUBLIC_API.md`, `docs/DECISIONS.md`, and `plans/ROADMAP.md`.

Phases 01–03 must be complete. Maximum-depth semantics (OD-005), deletion edge semantics (OD-017), and cross-commentable move behavior (OD-023) must be approved before implementation.

## Scope
- Implement adjacency-list parent/children relationships.
- Implement roots, ancestors, descendants, depth, and breadcrumbs.
- Implement moving/reparenting and sibling/root reordering.
- Prevent cycles and enforce configured maximum depth.
- Add the hierarchy maximum-depth configuration key and validation introduced by this phase to the base configuration.
- Implement `restrict`, `cascade`, and `promote` deletion policies.
- Implement soft-delete, restore, and force-delete semantics transactionally.
- Scope ordering to the commentable and parent.
- Add tests for traversal, ordering, cycles, depth, deletion policies, restore, and transaction rollback.

## Out of Scope
- No status transitions, visibility, moderation, editing, or author-owned rules (Phase 05).
- No query builder tree modes (Phase 06).
- No abuse reply limits (Phase 07).
- No events (Phase 08).
- No management API (Phase 09).
- No cache layer, bulk operations, recursive CTEs, nested sets, closure tables, or engine-specific hierarchy extensions.
- No cross-commentable moves unless approved in OD-023.

## Detailed Requirements
- Use a single-parent adjacency list through nullable `parent_id`; multiple roots are allowed.
- A comment has zero or one parent; a parent can have many children.
- Parent and child must belong to the same commentable unless OD-023 explicitly allows otherwise. Commentable scoping must work with Integer, UUID, and ULID commentable keys (D-036).
- Roots have depth `0`; breadcrumbs are root-to-self inclusive; descendants are depth-first pre-order ordered by `position` then `id`.
- Traversal must use iterative PHP traversal over portable queries (`where`, `whereIn`, `whereNull`, `orderBy`); do not require recursive CTEs.
- Ordering is scoped to the commentable and parent, including roots. Positions normalize to `0..n-1` after moves and reorders.
- Moving appends when position is omitted and normalizes both old and new sibling groups, unless OD-017 specifies otherwise.
- Reordering requires an exact permutation of the current sibling set.
- Cycles are rejected when moving a comment under itself or a descendant.
- Maximum depth is enforced on create and move, including subtree depth on move. Add the approved maximum-depth configuration key and validation in this phase; Phase 01 does not define domain hierarchy configuration.
- Creation and move reject soft-deleted parents; restore behavior with a trashed parent follows OD-017.
- Deletion policies: `restrict` (default), `cascade`, `promote`. Exact handling of soft-deleted children follows OD-017.
- Cascade soft delete soft-deletes active descendants; force delete removes the full subtree including trashed descendants per OD-017.
- Restore restores only the explicitly targeted comment; descendants are not automatically restored.
- Multi-step hierarchy mutations and deletion operations run in database transactions and roll back fully on failure.
- Deletion policies live in the deletion service; traversal lives in the hierarchy service.

## Acceptance Criteria
- [ ] Multiple roots work within a commentable.
- [ ] Hierarchy operations work with Integer, UUID, and ULID commentable keys.
- [ ] Each comment has at most one parent.
- [ ] Cycles are rejected.
- [ ] Maximum depth is enforced on create and move.
- [ ] Hierarchy maximum-depth configuration and validation are added in this phase.
- [ ] Roots, children, ancestors, descendants, depth, and breadcrumbs return correct results and ordering.
- [ ] Move and reorder preserve valid scoped positions and normalize sibling positions.
- [ ] All three deletion policies behave as approved.
- [ ] Cascade soft delete, force delete, and restore semantics match the approved decisions.
- [ ] Restoring a parent does not restore descendants.
- [ ] Transaction rollback is tested for multi-step hierarchy and deletion operations.
- [ ] Pest tests cover edge cases and portable traversal.
- [ ] No status, visibility, query builder, abuse, events, or management functionality was added.
- [ ] `docs/DEVELOPMENT_STATUS.md` is updated factually with actual results.

## Constraints
- Use portable queries; do not require recursive CTEs.
- Do not introduce a cache layer.
- Do not change child statuses when a parent's status changes.
- Do not implement cross-commentable moves unless approved.
- Present a planning-only proposal and wait for explicit approval before changing files.

## Required Agent Procedure
1. Inspect the current repository and phase dependencies.
2. Present a planning-only proposal with expected files, risks, commands, tests, and acceptance criteria.
3. Wait for explicit user approval before changing files.
4. Implement only this phase.
5. Execute tests and quality checks; report actual results.
6. Update `docs/DEVELOPMENT_STATUS.md` factually.
7. Stop after this phase and wait for approval. Do not begin Phase 05.
