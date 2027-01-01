# Phase 03 — Author & Eloquent Integration

## Objective
Deliver author integration, polymorphic commentable relationships, and opening/closing comments within the approved scope.

## Prerequisites
Read `AI_GUIDE.md`, `docs/SPECIFICATION.md`, `docs/ARCHITECTURE.md`, `docs/DATABASE.md`, `docs/PUBLIC_API.md`, `docs/DECISIONS.md`, and `plans/ROADMAP.md`.

Phases 01–02 must be complete. Author configuration and name resolution (OD-007), availability persistence (OD-009), IP/User-Agent capture (OD-020), and commentable integration (OD-022) must be approved before implementation.

## Scope
- Implement author integration for registered users, guests, and configurable author models.
- Implement guest commenting configuration and guest validation.
- Implement current author name resolution through an approved contract.
- Preserve comments when an author account is deleted; resolve missing authors to `null`.
- Implement polymorphic commentable relationships and optional/required commentable contract/trait per OD-022.
- Implement opening and closing comments for individual commentable records per OD-009.
- Implement optional IP and User-Agent collection configuration.
- Add tests for authorship, commentable relations, availability, and author deletion resilience.

## Out of Scope
- No author-owned edit/delete rules or status-gated operations (Phase 05).
- No hierarchy traversal, moving, reordering, or deletion policies (Phase 04).
- No status transitions, visibility, or moderation (Phase 05).
- No query builder or tree modes (Phase 06).
- No abuse protection or CAPTCHA (Phase 07).
- No events (Phase 08).
- No management API (Phase 09).
- No authentication, authorization, policies, or permissions.
- No notifications, UI, routes, or excluded features.

## Detailed Requirements
- No mandatory `User` model. Author configuration must support the approved author model setup.
- Registered authors are stored through nullable polymorphic author columns; guests use stored guest name and optional guest email.
- Guest commenting must be configurable; when disabled, guest comment creation is rejected.
- Guest name is required; guest email is optional; no email verification.
- Author display name must resolve from the current author record through the approved contract, not from a stored snapshot.
- If an author account is deleted, comments remain; the author relation resolves to `null`; the host can display `Deleted User`.
- Commentable models expose a polymorphic comments relationship through the approved trait/contract.
- Availability is per commentable record. Existing comments remain visible and manageable when commenting is closed.
- Closing must prevent new comments according to the approved decision (including whether replies are blocked).
- No settings table or persistence mechanism may be added unless approved in OD-009.
- IP and User-Agent collection must be optional and configurable; capture source follows OD-020.
- No authentication or authorization logic may be implemented in the package.

## Acceptance Criteria
- [ ] Models using the approved commentable integration can expose and query comments.
- [ ] A comment resolves its commentable and author relationships correctly.
- [ ] Registered authors and guests can create comments according to configuration.
- [ ] Guest commenting disabled rejects guest creation; guest name is required; guest email is optional.
- [ ] Author display name resolves the current author name, not a stored snapshot.
- [ ] Deleting an author account leaves comments intact and resolves the author relation to `null`.
- [ ] Opening and closing comments works per commentable record; closed commentables reject new comments while existing comments remain visible and manageable.
- [ ] IP and User-Agent collection respects configuration and approved capture source.
- [ ] Pest tests cover authorship, commentable relations, availability, and author deletion.
- [ ] No authentication, authorization, hierarchy, lifecycle, query builder, abuse, events, or management functionality was added.
- [ ] `docs/DEVELOPMENT_STATUS.md` is updated factually with actual results.

## Constraints
- Do not implement authentication or authorization.
- Do not require a specific `User` model.
- Do not assume a settings table or availability persistence without approval.
- Do not depend on `laravel-taxonomy`.
- Use portable polymorphic relationships.
- Present a planning-only proposal and wait for explicit approval before changing files.

## Required Agent Procedure
1. Inspect the current repository and phase dependencies.
2. Present a planning-only proposal with expected files, risks, commands, tests, and acceptance criteria.
3. Wait for explicit user approval before changing files.
4. Implement only this phase.
5. Execute tests and quality checks; report actual results.
6. Update `docs/DEVELOPMENT_STATUS.md` factually.
7. Stop after this phase and wait for approval. Do not begin Phase 04.
