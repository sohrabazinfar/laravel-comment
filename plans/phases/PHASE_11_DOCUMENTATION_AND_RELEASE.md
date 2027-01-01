# Phase 11 — Documentation & Release

## Objective
Deliver complete documentation, examples, public API review, and release readiness within the approved scope.

## Prerequisites
Read `AI_GUIDE.md`, `docs/SPECIFICATION.md`, `docs/ARCHITECTURE.md`, `docs/DATABASE.md`, `docs/PUBLIC_API.md`, `docs/DECISIONS.md`, and `plans/ROADMAP.md`.

Phases 01–10 must be complete. All open decisions affecting public behavior, persisted data, or compatibility must be resolved or explicitly documented as limitations.

## Scope
- Write complete English installation, configuration, usage, and API documentation.
- Document comments, authors, hierarchy, lifecycle, moderation, abuse protection, query API, management API, events, availability, exceptions, and limitations.
- Add practical examples that do not create core dependencies.
- Review README, package metadata, version constraints, and the release checklist.
- Verify documentation against the actual public API and tests.
- Review the public API for consistency and unintended exposure.
- Disclose known limitations.
- Produce release readiness documentation.

## Out of Scope
- No new features or changes to approved behavior.
- No excluded features.
- No publishing, tagging, or release without explicit user approval.
- No UI, auth, notifications, cache layer, or external services.
- No speculative APIs presented as finalized.

## Detailed Requirements
- Documentation must match implemented behavior exactly.
- Installation instructions must cover requirements, Composer installation, configuration publishing, migration publishing/running, and any host integration steps.
- Usage documentation must cover creation, authorship, guest comments and guest ownership, availability contract/resolver, Integer/UUID/ULID key support, hierarchy, lifecycle, moderation, author-owned operations, abuse protection, queries, management, deletion, restore/force delete, events, and exceptions.
- Examples must be executable or clearly marked illustrative and must not introduce core dependencies.
- The public API review must confirm:
  - No undocumented public API.
  - No imaginary feature claims.
  - No speculative API exposed as finalized.
  - No duplicated business rules between entry points.
  - Excluded features are absent.
- Release readiness must include a checklist covering tests, quality checks, database engine verification, documentation, limitations, versioning, and licensing.
- Known limitations must be disclosed honestly.
- No publish, tag, or release may be performed without explicit approval.
- `docs/DEVELOPMENT_STATUS.md` must reflect actual final verification results.

## Acceptance Criteria
- [ ] Documentation matches implemented behavior and the approved public API.
- [ ] Documentation covers Integer/UUID/ULID key support, host-managed guest ownership, and host-stored availability through the approved contract/resolver with no settings table.
- [ ] Installation instructions are verified against the actual package setup.
- [ ] Examples are executable or clearly marked illustrative.
- [ ] No undocumented public API or imaginary feature claims remain.
- [ ] Public API review is complete and recorded.
- [ ] Release readiness checklist is complete.
- [ ] Known limitations are disclosed.
- [ ] Pest tests, Pint, PHPStan/Larastan, and Composer validation pass with recorded results.
- [ ] Database compatibility evidence is referenced accurately.
- [ ] No new features or excluded functionality were added.
- [ ] No publish, tag, or release was performed without explicit approval.
- [ ] `docs/DEVELOPMENT_STATUS.md` is updated factually with actual results.

## Constraints
- Do not add new features during documentation polish.
- Do not publish or release without explicit approval.
- Do not claim behavior that is not implemented or verified.
- Do not add a dependency on `laravel-taxonomy`.
- Present a planning-only proposal and wait for explicit approval before changing files.

## Required Agent Procedure
1. Inspect the current repository and phase dependencies.
2. Present a planning-only proposal with expected files, risks, commands, tests, and acceptance criteria.
3. Wait for explicit user approval before changing files.
4. Implement only this phase.
5. Execute tests and quality checks; report actual results.
6. Update `docs/DEVELOPMENT_STATUS.md` factually.
7. Stop after this phase and wait for approval.
