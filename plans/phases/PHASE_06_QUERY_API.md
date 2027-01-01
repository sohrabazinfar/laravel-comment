# Phase 06 — Query API

## Objective
Deliver the query API within the approved scope: text search, filtering, sorting, pagination, and flat/tree result modes.

## Prerequisites
Read `AI_GUIDE.md`, `docs/SPECIFICATION.md`, `docs/ARCHITECTURE.md`, `docs/DATABASE.md`, `docs/PUBLIC_API.md`, `docs/DECISIONS.md`, and `plans/ROADMAP.md`.

Phases 01–05 must be complete. Default query visibility (OD-012), text search semantics (OD-013), tree result mode (OD-014), and sorting defaults (OD-015) must be approved before implementation.

## Scope
- Implement `CommentBuilder` extending Eloquent's `Builder`.
- Create the initial public facade and thin manager delegator exposing the query API. Phase 06 owns initial facade creation; Phase 09 extends the existing facade for management operations.
- Implement text search.
- Implement filters by status, author, commentable model/record, and parent.
- Implement sorting by `created_at` and `updated_at`.
- Implement pagination.
- Implement flat and tree result modes.
- Implement public visibility filtering and deleted-comment filters (`withTrashed`, `onlyTrashed`).
- Add tests for each filter, search, sorting, pagination, visibility, and tree/flat results.

## Out of Scope
- No abuse protection (Phase 07).
- No events (Phase 08).
- No management status counts, restore, or force-delete operations (Phase 09).
- No external search engine, cache layer, UI, routes, or excluded features.
- No new domain rules beyond querying existing behavior.
- No bulk operations unless approved.

## Detailed Requirements
- `CommentBuilder` extends Eloquent's `Builder` so global scopes, soft deletes, pagination, and native Eloquent methods remain available.
- Phase 06 creates the initial public facade and thin manager delegator for the query API. Do not create a second facade in later phases; Phase 09 extends the existing facade for management operations.
- General queries are unordered unless the caller orders them.
- Text search uses portable database queries with escaped wildcards and follows OD-013.
- Filters must support status, author (registered and guest per approved identity model), commentable type and record, and parent (including roots when parent is `null`).
- Commentable and author filters must support Integer, UUID, and ULID keys (D-036) according to the approved schema strategy (OD-010).
- Sorting must support `created_at` and `updated_at` with approved direction and tie-breakers (OD-015).
- Pagination must support standard Eloquent pagination; tree-mode pagination follows OD-014.
- Flat mode returns comments as a flat collection/query result.
- Tree mode returns the approved tree structure and ordering, reusing the hierarchy service traversal; do not create a second traversal engine.
- Public visibility filtering must apply the approved rule from Phase 05; tree mode must respect visibility according to OD-012/OD-014.
- `withTrashed()` and `onlyTrashed()` must work for management and deleted-comment listing.
- No external search engine and no mandatory cache layer.
- Query operations must not emit events.

## Acceptance Criteria
- [ ] `CommentBuilder` extends Eloquent's `Builder` and native Eloquent methods work.
- [ ] The initial public facade and thin manager delegator expose the query API entry point.
- [ ] Text search matches plain-text content according to the approved semantics.
- [ ] Filters by status, author, commentable model/record, and parent work.
- [ ] Commentable and author filters work with Integer, UUID, and ULID keys.
- [ ] Sorting by `created_at` and `updated_at` works with approved defaults.
- [ ] Pagination works for flat results and follows the approved tree-mode behavior.
- [ ] Flat and tree result modes return correct results and ordering.
- [ ] Public visibility filtering is correct; tree mode respects visibility.
- [ ] `withTrashed()` and `onlyTrashed()` work.
- [ ] No external search engine or cache layer was added.
- [ ] Pest tests cover filters, search, sorting, pagination, visibility, and tree/flat results.
- [ ] No abuse, events, management counts/restore, or excluded features were added.
- [ ] `docs/DEVELOPMENT_STATUS.md` is updated factually with actual results.

## Constraints
- Use Eloquent-native and portable database queries.
- Do not add an external search engine.
- Do not introduce a cache layer.
- Reuse hierarchy traversal; do not duplicate traversal logic.
- Present a planning-only proposal and wait for explicit approval before changing files.

## Required Agent Procedure
1. Inspect the current repository and phase dependencies.
2. Present a planning-only proposal with expected files, risks, commands, tests, and acceptance criteria.
3. Wait for explicit user approval before changing files.
4. Implement only this phase.
5. Execute tests and quality checks; report actual results.
6. Update `docs/DEVELOPMENT_STATUS.md` factually.
7. Stop after this phase and wait for approval. Do not begin Phase 07.
