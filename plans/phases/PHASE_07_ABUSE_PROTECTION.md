# Phase 07 — Abuse Protection

## Objective
Deliver abuse protection within the approved scope: rate limits, duplicate prevention, reply limits, and the CAPTCHA integration contract.

## Prerequisites
Read `AI_GUIDE.md`, `docs/SPECIFICATION.md`, `docs/ARCHITECTURE.md`, `docs/DATABASE.md`, `docs/PUBLIC_API.md`, `docs/DECISIONS.md`, and `plans/ROADMAP.md`.

Phases 01–06 must be complete. Abuse-protection details (OD-016) and author/guest identity decisions (OD-007, OD-008; secure host-managed guest identifier confirmed by D-037) must be approved before implementation.

## Scope
- Implement configurable rate limiting per author and time period.
- Implement duplicate comment prevention.
- Implement configurable reply limits.
- Implement the CAPTCHA contract/driver integration with no mandatory external service.
- Hook abuse checks into the comment creation path.
- Add the abuse-protection configuration keys and validation introduced by this phase to the base configuration.
- Add tests for limits, duplicate prevention, reply limits, and CAPTCHA behavior.

## Out of Scope
- No authentication or authorization implementation.
- No UI, routes, controllers, or notifications.
- No events (Phase 08) and no management API (Phase 09).
- No mandatory CAPTCHA service dependency.
- No mandatory cache layer; rate-limit storage follows the approved OD-016 decision.
- No revisions, media, metadata, reactions, reports, or bulk operations.

## Detailed Requirements
- Rate limiting is configurable per author and time period. Identity for registered authors and guests follows OD-016; guest rate limiting and duplicate prevention use the host-provided secure persistent guest identifier (D-037).
- Rate-limit storage follows the approved decision; do not introduce a mandatory cache layer without approval.
- Duplicate comment prevention follows the approved definition and window in OD-016.
- Reply limits are configurable and follow the approved definition in OD-016 (for example per comment, author, or time period).
- CAPTCHA integration uses an extensible contract/driver. The host binds a driver implementation; no external CAPTCHA service is required by the package.
- CAPTCHA invocation point, input, and failure behavior follow OD-016. Failure must raise a clear domain exception and prevent persistence.
- Abuse checks apply to comment creation (and reply creation where applicable) as approved. Management or author-owned operations behavior follows OD-016.
- Soft-deleted comments count toward limits only if approved in OD-016.
- Configuration must be validated when the abuse-protection configuration is introduced in this phase with clear exceptions. Phase 01 does not define domain abuse configuration.
- Abuse checks must not be bypassed by normal package creation paths.
- No authentication or authorization logic is implemented.

## Acceptance Criteria
- [ ] Rate limiting blocks comments beyond the configured limit and allows them after the configured period.
- [ ] Guest rate limiting and duplicate prevention use the host-provided secure persistent guest identifier.
- [ ] Duplicate comment prevention blocks duplicates according to the approved definition and window.
- [ ] Reply limits are enforced according to the approved definition.
- [ ] CAPTCHA driver is invoked when configured; verification failure blocks persistence with a clear exception.
- [ ] No mandatory external CAPTCHA service or dependency is required.
- [ ] Invalid abuse-protection configuration raises a clear configuration exception when introduced in this phase.
- [ ] Abuse-protection configuration keys and validation are added in this phase.
- [ ] Pest tests cover rate limits, duplicate prevention, reply limits, CAPTCHA success/failure, and config validation.
- [ ] No auth, UI, notifications, events, management API, or excluded features were added.
- [ ] `docs/DEVELOPMENT_STATUS.md` is updated factually with actual results.

## Constraints
- No mandatory external service.
- No authentication or authorization implementation.
- Do not introduce a cache layer unless approved for rate limiting.
- Host applications own CAPTCHA driver implementations.
- Present a planning-only proposal and wait for explicit approval before changing files.

## Required Agent Procedure
1. Inspect the current repository and phase dependencies.
2. Present a planning-only proposal with expected files, risks, commands, tests, and acceptance criteria.
3. Wait for explicit user approval before changing files.
4. Implement only this phase.
5. Execute tests and quality checks; report actual results.
6. Update `docs/DEVELOPMENT_STATUS.md` factually.
7. Stop after this phase and wait for approval. Do not begin Phase 08.
