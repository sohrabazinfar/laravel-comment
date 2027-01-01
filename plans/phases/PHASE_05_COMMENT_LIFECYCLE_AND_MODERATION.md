# Phase 05 — Comment Lifecycle & Moderation

## Objective
Deliver comment lifecycle and moderation within the approved scope: status transitions, visibility, editing, deletion and moderation, and author-owned rules.

## Prerequisites
Read `AI_GUIDE.md`, `docs/SPECIFICATION.md`, `docs/ARCHITECTURE.md`, `docs/DATABASE.md`, `docs/PUBLIC_API.md`, `docs/DECISIONS.md`, and `plans/ROADMAP.md`.

Phases 01–04 must be complete. Status transitions (OD-011), default query visibility and soft-deleted ancestor behavior (OD-012), author-owned operation and guest ownership integration details (OD-008; secure host-managed guest ownership confirmed by D-037), editing semantics (OD-024), and initial-status behavior (OD-025) must be approved before implementation.

## Scope
- Implement fixed statuses and configurable initial status behavior.
- Implement status transitions and moderation operations.
- Implement the public visibility rule: approved comment and approved ancestors throughout its hierarchy.
- Ensure changing a parent's status does not automatically change child statuses.
- Implement editing with `edited_at` and no revision history.
- Implement author-owned edit and delete rules: only while status is `pending`.
- Implement management/moderator edit, moderation, and deletion operations regardless of author status rules, subject to host authorization.
- Implement soft delete, restore, and force delete through the deletion service.
- Add tests for status transitions, visibility chains, editing, author-owned rules, moderation, and deletion.

## Out of Scope
- No query builder or tree modes (Phase 06).
- No abuse protection (Phase 07).
- No events or transaction event semantics (Phase 08).
- No management API listing, deleted-comment listing, or status counts (Phase 09).
- No notifications, revision history, authentication, authorization, UI, routes, or excluded features.
- No status auto-cascade to children.

## Detailed Requirements
- Statuses are exactly `pending`, `approved`, `rejected`, `spam`, `hidden`.
- Initial status is configurable and validated. An explicit initial status override follows OD-025.
- Allowed status transitions follow OD-011. Invalid transitions must raise a clear domain exception.
- Public visibility requires the comment to be `approved` and every ancestor to be approved and present. Soft-deleted ancestors affect visibility according to OD-012.
- Changing a parent's status must not change child statuses.
- Editing validates content length, updates content, and sets `edited_at`; no revision or history is stored. Exact `edited_at` and status-reset semantics follow OD-024.
- Author-owned edit and delete operations are allowed only when the comment's status is `pending` and the supplied author identity matches the comment author per OD-008.
- For guest-owned comments, ownership is verified using the host-provided secure persistent guest identifier received through the approved integration mechanism (D-037). The package must not generate or manage the guest identifier itself.
- Author-owned rules are package behavior rules, not authorization. The host application decides who may perform operations.
- Management/moderator operations may edit or moderate comments regardless of status, but must obey hierarchy and deletion policies and host authorization.
- Deletion uses the deletion service and obeys the configured deletion policy. Author deletion policy behavior follows OD-017.
- Restore restores only the targeted comment; force delete follows the deletion policy.
- No authentication or authorization implementation is added.
- No events are implemented in this phase; operations must be structured so Phase 08 can add events without changing behavior.

## Acceptance Criteria
- [ ] Statuses are validated against the five fixed values.
- [ ] Configured initial status is applied on creation.
- [ ] Status transitions follow the approved rules; invalid transitions are rejected.
- [ ] Public visibility is correct for approved comments with approved ancestors and false when any ancestor is not approved or is missing.
- [ ] Changing a parent's status does not change child statuses.
- [ ] Editing updates content, sets `edited_at`, and stores no revision history.
- [ ] Authors can edit and delete their own comments only while status is `pending`; non-pending or non-owner operations are rejected.
- [ ] Guest-owned comments can be edited and deleted by their owner through the approved guest identifier integration only while status is `pending`.
- [ ] Management/moderator operations can edit and moderate comments regardless of status when called through the management path.
- [ ] Deletion policies, restore, and force delete behave as approved.
- [ ] Pest tests cover lifecycle, visibility, editing, author-owned rules, moderation, and deletion.
- [ ] No query builder, abuse, events, management listing/counts, auth, UI, or notifications were added.
- [ ] `docs/DEVELOPMENT_STATUS.md` is updated factually with actual results.

## Constraints
- No authentication or authorization implementation; host owns access control.
- No notifications, revision history, or UI.
- No status auto-cascade to children.
- Do not add events in this phase.
- Present a planning-only proposal and wait for explicit approval before changing files.

## Required Agent Procedure
1. Inspect the current repository and phase dependencies.
2. Present a planning-only proposal with expected files, risks, commands, tests, and acceptance criteria.
3. Wait for explicit user approval before changing files.
4. Implement only this phase.
5. Execute tests and quality checks; report actual results.
6. Update `docs/DEVELOPMENT_STATUS.md` factually.
7. Stop after this phase and wait for approval. Do not begin Phase 06.
