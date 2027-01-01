# Phase 01 — Foundation & Architecture

## Objective
Deliver the package foundation capability within the approved scope: package structure, Composer metadata, service provider, configuration schema and validation, and the test and quality foundation. No domain functionality is implemented in this phase.

## Prerequisites
Read `AI_GUIDE.md`, `docs/SPECIFICATION.md`, `docs/ARCHITECTURE.md`, `docs/DATABASE.md`, `docs/PUBLIC_API.md`, `docs/DECISIONS.md`, and `plans/ROADMAP.md`.

Package identity (OD-001) and platform baseline (OD-002) must be approved before implementation. Any configuration schema keys that depend on open decisions must be resolved or explicitly deferred.

## Scope
- Inspect repository and current Composer/package state.
- Establish package metadata and autoloading for the approved package identity.
- Set up Laravel package discovery and the service provider.
- Add/publish the package configuration file with the approved initial schema.
- Validate configuration during application boot with clear exceptions.
- Set up the Pest/Testbench testing environment appropriate to the approved Laravel version.
- Add PHPStan/Larastan and Laravel Pint configuration and Composer scripts.
- Add minimal provider and configuration tests.
- Establish the proposed source directory structure only to the extent needed for foundation.

## Out of Scope
- No migrations, database tables, `Comment` model, or status enum (Phase 02).
- No author integration, commentable relationships, or availability behavior (Phase 03).
- No hierarchy, lifecycle, moderation, query, abuse protection, events, or management API.
- No UI, routes, controllers, authentication, or authorization.
- No cache layer, notifications, reactions, reports, media, metadata, or revisions.
- No CI database matrix (Phase 10) and no release publication (Phase 11).
- No dependency on `laravel-taxonomy`.

## Detailed Requirements
- Composer metadata must match the approved package identity, PSR-4 autoloading, Laravel provider discovery, and platform constraints.
- The service provider must merge and publish configuration using a documented publish tag.
- Configuration must contain only approved keys and documented defaults. Do not add speculative keys for excluded features.
- Boot-time validation must reject invalid statuses, invalid initial status, invalid content length bounds, invalid hierarchy depth configuration, invalid deletion policy, invalid author/guest configuration, and invalid abuse-protection configuration where those keys exist.
- Invalid configuration must raise a clear configuration exception; do not silently fall back.
- The test harness must boot the package under Testbench and run Pest tests.
- Quality tooling must include Pint and PHPStan/Larastan at the approved level, plus Composer validation.
- No domain behavior, model, migration, or service may be added in this phase.

## Acceptance Criteria
- [ ] `composer validate --strict` passes and the package autoloads.
- [ ] Laravel discovers the provider through standard package discovery.
- [ ] Configuration is merged and its publish mapping is registered and points to the package config file.
- [ ] Valid configuration boots successfully; invalid configuration raises the documented configuration exception with a clear message.
- [ ] Pest runs successfully in the local supported environment.
- [ ] Laravel Pint passes.
- [ ] PHPStan/Larastan passes at the approved level.
- [ ] No migrations, models, domain services, routes, controllers, or excluded features were added.
- [ ] `docs/DEVELOPMENT_STATUS.md` is updated factually with actual commands and results.

## Constraints
- Inspect the repository before proposing file changes.
- Present a planning-only proposal and wait for explicit approval before changing files.
- Do not assume repository state from an earlier report.
- No domain functionality beyond foundation.
- No external runtime dependencies beyond approved Laravel components and testing/quality tools.
- No dependency on `laravel-taxonomy`.
- No unsupported claims about tests or compatibility.

## Required Agent Procedure
1. Inspect the current repository and phase dependencies.
2. Present a planning-only proposal with expected files, risks, commands, tests, and acceptance criteria.
3. Wait for explicit user approval before changing files.
4. Implement only this phase.
5. Execute tests and quality checks; report actual results.
6. Update `docs/DEVELOPMENT_STATUS.md` factually.
7. Stop after this phase and wait for approval. Do not begin Phase 02.
