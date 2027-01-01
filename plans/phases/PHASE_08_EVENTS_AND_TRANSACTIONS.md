# Phase 08 — Events & Transactions

## Objective
Deliver lifecycle events and transaction semantics within the approved scope: lifecycle events, veto behavior, transactions, and after-commit semantics, following the Laravel Taxonomy event architecture adapted to Comment.

## Prerequisites
Read `AI_GUIDE.md`, `docs/SPECIFICATION.md`, `docs/ARCHITECTURE.md`, `docs/DATABASE.md`, `docs/PUBLIC_API.md`, `docs/DECISIONS.md`, and `plans/ROADMAP.md`.

Phases 01–07 must be complete. Event names, payloads, granularity, and event-emission rules (OD-018) must be approved before implementation.

## Scope
- Implement approved lifecycle event classes and payloads.
- Implement vetoable pre-operation event behavior.
- Implement successful post-operation event behavior with after-commit semantics.
- Apply Laravel database transactions to important multi-step operations.
- Document event order and behavior on transaction rollback.
- Add tests for veto, after-commit dispatch, rollback suppression, cascade event granularity, and no-op behavior.

## Out of Scope
- No notifications implementation; host applications implement notifications through listeners.
- No custom event framework or package listeners.
- No UI, routes, auth, cache invalidation, or excluded features.
- No new domain rules beyond event/transaction integration.
- No management API listing/counts (Phase 09).

## Detailed Requirements
- Follow the Taxonomy event architecture and conventions, adapted to Comment:
  - Vetoable pre-operation events use a cancellation trait with `cancel()` and `isCancelled()`; cancellation throws an operation-vetoed exception before any persistence and emits no post-operation event.
  - Post-operation events implement `Illuminate\Contracts\Events\ShouldDispatchAfterCommit`.
  - Post-operation events are dispatched after the service transaction returns and are deferred until the outermost commit; they are suppressed when the operation or an enclosing transaction rolls back.
  - The event dispatcher is injected into services; no custom event registry or queue is added.
  - Listener exceptions propagate; listeners remain application-owned.
- Event list and payloads follow OD-018. Proposed baseline:
  - Vetoable: `CommentCreating`, `CommentUpdating`, `CommentDeleting`.
  - Post-operation: `CommentCreated`, `CommentUpdated`, `CommentDeleted`, `ParentChanged`, `StatusChanged`, `Reordered`.
- Event emission rules follow OD-018, including:
  - Cascade deletion emits one deletion event for the requested comment, not one per descendant.
  - Idempotent no-ops emit no events.
  - `StatusChanged` is emitted only when the stored status changes; creation behavior follows OD-018.
  - `ParentChanged` is emitted only when a move changes the parent.
  - `Reordered` is emitted only when positions change.
  - Restore and query operations emit no events unless approved otherwise.
  - Author-owned and management operations emit the same lifecycle events unless approved otherwise.
- Transactions must cover multi-step operations: create, update, delete, force delete, move, reorder, cascade, and promote.
- Preserve nested transaction compatibility using Laravel savepoints.
- Do not swallow database exceptions.
- After-commit events must not fire on rollback.
- No package listeners are registered.

## Acceptance Criteria
- [ ] All approved event classes and payloads exist and are documented.
- [ ] Cancelling a vetoable event prevents the operation and throws the documented exception; no post-operation event is emitted.
- [ ] Failed or rolled-back operations do not emit post-operation events.
- [ ] After-commit events fire only after a successful commit.
- [ ] Cascade deletion emits one deletion event for the requested comment.
- [ ] Idempotent no-ops emit no events.
- [ ] Multi-step operations roll back fully on failure.
- [ ] Listener exceptions propagate and listeners remain application-owned.
- [ ] Pest tests cover veto, after-commit, rollback, cascade granularity, and no-op behavior.
- [ ] No notifications, custom event framework, package listeners, or excluded features were added.
- [ ] `docs/DEVELOPMENT_STATUS.md` is updated factually with actual results.

## Constraints
- Do not build a custom event framework.
- Do not ship application-specific listeners.
- Do not implement notifications.
- Follow the Taxonomy event conventions and approved OD-018 decisions.
- Present a planning-only proposal and wait for explicit approval before changing files.

## Required Agent Procedure
1. Inspect the current repository and phase dependencies.
2. Present a planning-only proposal with expected files, risks, commands, tests, and acceptance criteria.
3. Wait for explicit user approval before changing files.
4. Implement only this phase.
5. Execute tests and quality checks; report actual results.
6. Update `docs/DEVELOPMENT_STATUS.md` factually.
7. Stop after this phase and wait for approval. Do not begin Phase 09.
