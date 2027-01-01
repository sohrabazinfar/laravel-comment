# Phase 03 — Author & Eloquent Integration

## Objective
Deliver author integration, polymorphic commentable relationships, and opening/closing comments within the approved scope.

## Prerequisites
Read `AI_GUIDE.md`, `docs/SPECIFICATION.md`, `docs/ARCHITECTURE.md`, `docs/DATABASE.md`, `docs/PUBLIC_API.md`, `docs/DECISIONS.md`, and `plans/ROADMAP.md`.

Phases 01–02 must be complete. Author configuration and name resolution (OD-007), guest commenting and IP/User-Agent defaults (OD-006), guest ownership identifier integration details (OD-008; secure host-managed guest ownership confirmed by D-037), availability contract/resolver shape (OD-009; host-owned storage and no settings table confirmed by D-038), IP/User-Agent capture (OD-020), and commentable integration (OD-022) must be approved before implementation.

## Scope
- Implement author integration for registered users, guests, and configurable author models.
- Implement guest commenting configuration and guest validation.
- Implement secure guest ownership integration: receive and use the host-generated, host-managed secure persistent guest identifier per OD-008.
- Implement current author name resolution through an approved contract.
- Preserve comments when an author account is deleted; resolve missing authors to `null`.
- Implement polymorphic commentable relationships supporting Integer, UUID, and ULID commentable keys.
- Implement optional/required commentable contract/trait per OD-022.
- Implement availability checks through an extensible contract or resolver per OD-009; the host stores open/closed state and no settings table is introduced.
- Implement optional IP and User-Agent collection configuration.
- Add the author/guest/IP/User-Agent/availability integration configuration keys and validation introduced by this phase to the base configuration.
- Add tests for authorship, guest ownership, commentable relations, availability, and author deletion resilience.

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
- Secure guest ownership is supported: the host generates and manages a secure persistent guest identifier; the package provides an integration mechanism to receive and use it per OD-008. The package must not generate or manage the guest identifier itself.
- Author display name must resolve from the current author record through the approved contract, not from a stored snapshot.
- If an author account is deleted, comments remain; the author relation resolves to `null`; the host can display `Deleted User`.
- Commentable models expose a polymorphic comments relationship through the approved trait/contract and may use Integer, UUID, or ULID primary keys (D-036). The exact key schema follows OD-010.
- Availability is per commentable record. The host application stores whether comments are open or closed; the package checks availability through the approved extensible contract or resolver (D-038). The package must not introduce a dedicated settings table.
- Existing comments remain visible and manageable when commenting is closed.
- Closing must prevent new comments according to the approved decision (including whether replies are blocked).
- IP and User-Agent collection must be optional and configurable; capture source follows OD-020.
- Phase 01 provides only the base config file and publishing mechanism; Phase 03 owns the author/guest/IP/User-Agent/availability integration config keys and their validation.
- No authentication or authorization logic may be implemented in the package.

## Acceptance Criteria
- [ ] Models using the approved commentable integration can expose and query comments.
- [ ] Commentable relationships support Integer, UUID, and ULID commentable keys.
- [ ] A comment resolves its commentable and author relationships correctly.
- [ ] Registered authors and guests can create comments according to configuration.
- [ ] Guest commenting disabled rejects guest creation; guest name is required; guest email is optional.
- [ ] Guest ownership integration receives and uses the host-generated secure persistent guest identifier.
- [ ] Author display name resolves the current author name, not a stored snapshot.
- [ ] Deleting an author account leaves comments intact and resolves the author relation to `null`.
- [ ] Availability checks use the approved contract/resolver; closed commentables reject new comments while existing comments remain visible and manageable.
- [ ] No dedicated settings table for comment availability exists.
- [ ] IP and User-Agent collection respects configuration and approved capture source.
- [ ] Author/guest/IP/User-Agent/availability integration configuration keys and validation are added in this phase.
- [ ] Pest tests cover authorship, guest ownership, commentable relations, availability, and author deletion.
- [ ] No authentication, authorization, hierarchy, lifecycle, query builder, abuse, events, or management functionality was added.
- [ ] `docs/DEVELOPMENT_STATUS.md` is updated factually with actual results.

## Constraints
- Do not implement authentication or authorization.
- Do not require a specific `User` model.
- Do not introduce a dedicated settings table for availability (D-038); use the approved contract/resolver with host-owned storage.
- Support Integer, UUID, and ULID commentable keys; do not use an integer-only polymorphic schema.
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
