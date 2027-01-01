# Phase 01 — Foundation & Architecture

## Objective
Deliver the package foundation capability within the approved scope: package identity and Composer metadata, a minimal service provider, a base configuration file and publishing mechanism, the public Facade and lightweight Manager, minimal testing infrastructure, static analysis and code-style tooling, and basic package bootstrapping and validation.

No domain functionality, complete domain configuration schema, or domain-specific boot-time validation is implemented in this phase.

## Prerequisites
Read `AI_GUIDE.md`, `docs/SPECIFICATION.md`, `docs/ARCHITECTURE.md`, `docs/DATABASE.md`, `docs/PUBLIC_API.md`, `docs/DECISIONS.md`, and `plans/ROADMAP.md`.

The following decisions must be approved before implementation:

- Package identity (OD-001): Composer name, namespace, config filename, config publish tag, provider name, and facade name reservation.
- Platform and tooling baseline for Phase 01 (OD-002): PHP/Laravel constraints, Pest/Testbench/PHPStan/Larastan/Pint versions, and PHPStan level.
- Package license and required Composer metadata (OD-029).
- Composer runtime dependency strategy (OD-030): `illuminate/*` components versus `laravel/framework`.

Phase 10 CI matrix engine versions (OD-031) are not required for Phase 01. Domain-specific configuration and validation decisions are resolved in the phases that introduce those features; Phase 01 must not require or invent them.

## Scope
- Inspect repository and current Composer/package state.
- Establish package metadata and autoloading for the approved package identity.
- Set up Laravel package discovery and a minimal service provider.
- Create the public Facade and lightweight Manager delegator as the package foundation entry point (D-044).
- Add/publish the base package configuration file with the approved foundation-level content.
- Provide basic package bootstrapping and foundation-level configuration validation only.
- Set up Pest and Orchestra Testbench with `tests/Pest.php`, a base package `TestCase`, and Unit/Feature test organization.
- Add PHPStan/Larastan and Laravel Pint configuration and Composer scripts.
- Add minimal provider, configuration publishing, and foundation validation tests.
- Create only the minimal source files needed for foundation bootstrapping; do not create placeholder classes or speculative abstractions for future phases.

## Out of Scope
- No complete domain configuration schema and no domain-specific boot-time validation. Domain configuration keys and validation are deferred to the phases that introduce those features.
- No domain facade operations. The Facade and Manager foundation is created in Phase 01; Phase 06 extends it with the query API and Phase 09 extends it with management operations.
- No domain contracts or resolvers.
- No models, migrations, or status enums (Phase 02).
- No domain services.
- No author integration, commentable relationships, or availability behavior (Phase 03).
- No hierarchy, lifecycle, moderation, query, abuse protection, or management API.
- No event classes, custom event infrastructure, event registries, package listeners, or provider listener registration (Phase 08).
- No placeholder classes or speculative abstractions for future phases.
- No UI, routes, controllers, authentication, authorization, or frontend infrastructure.
- No cache layer, notifications, reactions, reports, media, metadata, or revisions.
- No CI database matrix (Phase 10) and no release publication (Phase 11).
- No dependency on `laravel-taxonomy`.

## Detailed Requirements

### Package identity and Composer metadata
- Composer metadata must match the approved package identity and include the approved license, description, PSR-4 autoloading, Laravel provider discovery, PHP/Laravel constraints, runtime dependencies, development dependencies, and Composer scripts.
- Use the approved runtime dependency strategy (OD-030). Do not add a dependency on `laravel-taxonomy`.
- Use development dependencies approved for Phase 01, including Pest, Orchestra Testbench, PHPStan/Larastan, and Laravel Pint.
- `composer validate --strict` must pass.
- Document the supported PHP/Laravel compatibility baseline. Do not claim compatibility beyond the approved and tested baseline.

### Minimal service provider and bootstrapping
- The service provider must merge and publish the base configuration using the approved publish tag.
- The provider must boot successfully under Orchestra Testbench.
- The provider must bind the lightweight Manager in the Laravel container so the Facade resolves it through the container.
- The provider must not register routes, controllers, listeners, event registries, domain bindings, or domain services.
- Basic package bootstrapping and validation in Phase 01 are limited to foundation-level configuration structure. Do not validate domain keys that are introduced by later phases.
- Invalid foundation-level configuration must raise a clear configuration exception; do not silently fall back.

### Public Facade and Manager
- Create the public Facade using the approved facade name and namespace.
- Create the lightweight Manager as a thin delegator with no domain logic. Domain operations are added by later phases.
- The Facade must resolve the Manager through Laravel's container.
- Do not create domain contracts, resolvers, models, migrations, domain services, event infrastructure, or placeholder domain classes in Phase 01.

### Base configuration
- Create the base configuration file using the approved config filename.
- Include only approved foundation-level content. Do not add domain keys for comments, statuses, content lengths, hierarchy depth, deletion policies, authors/guests, availability, abuse protection, or events in Phase 01.
- Register the configuration publish mapping to the package config file.
- Later phases add their own domain configuration keys and validation.

### Testing foundation
- Use Pest and Orchestra Testbench.
- Provide `tests/Pest.php`, a base package `TestCase`, and Unit/Feature test organization.
- Tests must cover provider discovery, configuration merge, configuration publishing mapping, package bootstrapping, and foundation-level validation behavior.
- Do not introduce unnecessary database assumptions, migrations, or `RefreshDatabase` usage in Phase 01.

### Tooling
- Provide Laravel Pint configuration and Composer formatting script.
- Provide PHPStan/Larastan configuration at the approved level and Composer analysis script.
- Provide Composer test script for Pest.
- Phase 01 does not add the CI database matrix; Phase 10 owns CI matrix and cross-engine compatibility verification.

### Architectural constraints
- Support for Integer, UUID, and ULID primary keys must not be undermined by integer-only assumptions in foundation code, configuration, tests, or tooling. The schema strategy is evaluated in Phase 02/10.
- The package must never generate or manage guest ownership identifiers. Guest ownership identifier integration belongs to Phase 03; the host generates and manages the identifier.
- No dedicated comment availability settings table may be introduced. Availability integration belongs to Phase 03; the host owns availability storage and the package provides an extensible contract or resolver.
- No dependency on `laravel-taxonomy`.
- No authentication, authorization, UI, or frontend infrastructure.
- Future contracts and resolvers must use Laravel's container where appropriate. Do not introduce a custom plugin or extension registry.
- Phase 01 must not create domain contracts or resolvers, models, migrations, domain services, event classes, custom event infrastructure, event registries, package listeners, provider listener registration, placeholder classes, or speculative abstractions. The public Facade and lightweight Manager are the approved foundation exception (D-044).

## Acceptance Criteria
- [ ] `composer validate --strict` passes and the package autoloads.
- [ ] Required Composer metadata, including the approved license and approved dependency strategy, is present and valid.
- [ ] Laravel discovers the provider through standard package discovery.
- [ ] The public Facade resolves the lightweight Manager through Laravel's container.
- [ ] The Manager is registered as a singleton and contains no domain operations.
- [ ] Configuration is merged and its publish mapping is registered and points to the package config file.
- [ ] The provider boots successfully under Orchestra Testbench with the base configuration.
- [ ] Foundation-level configuration validation behavior is covered by tests; invalid foundation-level configuration raises the documented configuration exception.
- [ ] Pest runs successfully in the local supported environment with `tests/Pest.php`, base `TestCase`, and Unit/Feature organization.
- [ ] No unnecessary database assumptions, migrations, or `RefreshDatabase` usage were added in Phase 01.
- [ ] Laravel Pint passes.
- [ ] PHPStan/Larastan passes at the approved level.
- [ ] No `laravel-taxonomy` dependency exists.
- [ ] No domain contracts or resolvers, models, migrations, domain services, event classes, custom event infrastructure, event registries, package listeners, provider listener registration, placeholder classes, or speculative abstractions were created.
- [ ] The Facade and Manager contain no domain operations.
- [ ] No integer-only polymorphic assumptions were introduced.
- [ ] No guest identifier generation or management was introduced.
- [ ] No comment availability settings table was introduced.
- [ ] No authentication, authorization, UI, frontend, routes, or controllers were introduced.
- [ ] No complete domain configuration schema or domain-specific boot-time validation was added in Phase 01.
- [ ] No CI database matrix was added in Phase 01.
- [ ] `docs/DEVELOPMENT_STATUS.md` is updated factually with actual commands and results.

## Constraints
- Inspect the repository before proposing file changes.
- Present a planning-only proposal and wait for explicit approval before changing files.
- Do not assume repository state from an earlier report.
- No domain functionality beyond foundation.
- No external runtime dependencies beyond the approved dependency strategy.
- No dependency on `laravel-taxonomy`.
- No unsupported claims about tests or compatibility.
- Preserve the approved 11-phase roadmap and phase dependencies.
- Do not require or implement domain configuration schemas or domain-specific validation in Phase 01; defer them to the phases that introduce those features.
- Phase 10 owns CI matrix and cross-engine compatibility verification; Phase 01 must not add the CI database matrix.

## Required Agent Procedure
1. Inspect the current repository and phase dependencies.
2. Present a planning-only proposal with expected files, risks, commands, tests, and acceptance criteria.
3. Wait for explicit user approval before changing files.
4. Implement only this phase.
5. Execute tests and quality checks; report actual results.
6. Update `docs/DEVELOPMENT_STATUS.md` factually.
7. Stop after this phase and wait for approval. Do not begin Phase 02.
