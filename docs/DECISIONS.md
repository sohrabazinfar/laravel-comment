# Decision Log — Laravel Comment

This file records decisions already approved. Do not ask the user to reconfirm them. Proposed implementation details and unresolved questions are recorded separately and are not confirmed decisions.

## Confirmed decisions

| ID | Decision |
|---|---|
| D-001 | The package is a standalone Laravel Core package. It has no dependency on `laravel-taxonomy` and must remain completely independent at runtime. |
| D-002 | Comments are supported on any Eloquent model through polymorphic relationships. |
| D-003 | There is no UI, frontend, or mandatory admin routes. |
| D-004 | No authentication or authorization implementation. The host application owns authentication, authorization, policies, and permissions. |
| D-005 | Prefer Laravel and Eloquent native capabilities. Avoid unnecessary external dependencies. |
| D-006 | Comment content is plain text only. No HTML or Markdown storage. |
| D-007 | Minimum and maximum content length are configurable. |
| D-008 | Comments can be edited. `edited_at` is stored. No revision or edit history is stored. |
| D-009 | Statuses are fixed: `pending`, `approved`, `rejected`, `spam`, `hidden`. |
| D-010 | The initial comment status is configurable. |
| D-011 | Public visibility requires an approved comment and approved ancestors throughout its hierarchy. |
| D-012 | Changing a parent's status does not automatically change child statuses. |
| D-013 | Nested comments and replies are supported. Maximum depth is configurable. |
| D-014 | Hierarchy follows the actual hierarchy engineering approach used by Laravel Taxonomy: adjacency-list parent/children with portable traversal and no requirement for recursive CTEs. |
| D-015 | Hierarchy supports parent/children, roots, ancestors, descendants, depth, breadcrumbs, moving, and reordering. |
| D-016 | Circular hierarchy is prevented. |
| D-017 | Transactional operations are used where required. |
| D-018 | Deletion policies are `restrict`, `cascade`, and `promote`. The default deletion policy is `restrict`. |
| D-019 | Soft delete is the default deletion behavior. Restore and force delete are supported. |
| D-020 | Restoring a parent does not automatically restore descendants. |
| D-021 | No mandatory `User` model. Registered users, guests, and configurable author models are supported. |
| D-022 | Guest commenting is configurable. Guest name is required. Guest email is optional. There is no email verification. |
| D-023 | IP and User-Agent collection are optional and configurable. |
| D-024 | The author's current name is displayed, not a stored name snapshot. If an author account is deleted, comments remain. The host application can display `Deleted User` for an unavailable author. |
| D-025 | Authors may edit their own comments only while status is `pending`. Authors may delete their own comments only while status is `pending`. These are package behavior rules, not a replacement for host authorization. The host application remains responsible for deciding who is allowed to perform operations. |
| D-026 | A management API supports listing, editing, moderating, deleting, restoring, and force-deleting comments. It supports listing deleted comments, counting comments by status, and managing hierarchy and replies. There is no management UI. |
| D-027 | Abuse protection includes configurable rate limiting, configurable limits per author and time period, duplicate comment prevention, configurable reply limits, and CAPTCHA integration through an extensible contract/driver. No mandatory CAPTCHA service dependency is allowed. |
| D-028 | Events follow Laravel Taxonomy's actual event architecture and conventions, adapted to Comment: event naming, cancellation behavior, payloads, dispatch timing, transaction semantics, and after-commit behavior. Notifications are explicitly out of scope; host applications implement notifications through event listeners. |
| D-029 | The query API supports text search; filters by status, author, commentable model/record, and parent; sorting by `created_at` and `updated_at`; pagination; and flat and tree result modes. No external search engine is used. |
| D-030 | The package supports opening and closing comments for individual commentable records. Existing comments remain visible and manageable when commenting is closed. Do not assume a separate settings table or a specific persistence mechanism without architectural justification. |
| D-031 | Explicit version-one exclusions: reactions, likes, or dislikes; reports or reporting; media and attachments; meta or custom fields; revision history; notifications; authentication or authorization implementation; mandatory external services. |
| D-032 | Keep the architecture extensible where reasonable without implementing excluded features. |
| D-033 | Do not introduce a mandatory cache layer without a demonstrated requirement. Do not add independent phases for caching, media, metadata, or bulk operations. |
| D-034 | The approved implementation roadmap consists of exactly 11 phases with explicit dependencies as listed in `plans/ROADMAP.md`. |
| D-035 | This repository initialization is planning-only. No PHP source, migrations, Composer runtime dependencies, tests, or releases are created. |
| D-036 | The package must support Integer, UUID, and ULID primary keys for both Commentable and Author models. It must not rely on an integer-only polymorphic schema. The exact database schema and compatibility strategy are evaluated and implemented in the relevant phases. |
| D-037 | The package must support secure guest comment ownership. The host application is responsible for generating and managing a secure, persistent guest identifier. The package must provide an integration mechanism to receive and use this identifier. |
| D-038 | The host application is responsible for storing whether comments are open or closed for each Commentable record. The package must provide an extensible contract or resolver to check comment availability. The package must not introduce a dedicated settings table for this purpose. |
| D-039 | Phase 01 focuses exclusively on package foundation: package identity and Composer metadata, minimal service provider, base configuration and publishing, minimal testing infrastructure, static analysis and code-style tooling, and basic bootstrapping/validation. Complete domain configuration schemas and domain-specific boot-time validation are deferred to the phases that introduce those features. |
| D-040 | Phase 01 must not create domain contracts or resolvers, models, migrations, domain services, event classes, custom event infrastructure, event registries, package listeners, provider listener registration, placeholder classes, or speculative abstractions. The public Facade and lightweight Manager are created in Phase 01 per D-044. Future contracts and resolvers must use Laravel's container where appropriate; no custom plugin or extension registry is introduced. |
| D-041 | Superseded by D-044. Phase 06 owns initial creation of the public facade and query entry point. Phase 09 extends the existing facade for management operations. Phase 01 creates no facade. |
| D-042 | Composer metadata must include the approved package identity, description, license, PSR-4 autoloading, Laravel provider discovery, PHP/Laravel constraints, runtime dependency strategy, development dependencies, and Composer scripts, and must pass `composer validate --strict`. The license value and exact compatibility/dependency choices remain open (OD-029, OD-002, OD-030). |
| D-043 | Phase 01 owns foundation tooling and bootstrapping. Phase 10 owns the CI database matrix and cross-engine compatibility verification. Phase 01 tooling requirements are separated from Phase 10 CI matrix requirements. |
| D-044 | The public Facade and lightweight Manager are part of the package foundation (Phase 01), following the general `laravel-taxonomy` architecture: a Facade entry point, a lightweight Manager delegator, and Laravel-native services for domain operations. Phase 06 extends the existing facade/manager with the query API; Phase 09 extends it with management operations. Supersedes D-041. |

## Proposed implementation details (pending approval)

These are proposals for how to satisfy confirmed decisions. They are not approved decisions and must be confirmed in the relevant phase or open decision.

| ID | Proposal |
|---|---|
| P-001 | Package identity follows the reference conventions: Composer name `sohrabazinfar/laravel-comment`, namespace `SohrabAzinfar\Comment`, service provider `CommentServiceProvider`, config file `comment.php`, facade `SohrabAzinfar\Comment\Facades\Comment`. License value pending OD-029. Pending OD-001. |
| P-002 | Platform baseline follows the reference: PHP 8.4+, Laravel 13+, Pest, PHPStan/Larastan, Laravel Pint, and official database targets MySQL, MariaDB, PostgreSQL, and SQLite. Phase 01 requires the platform/tooling subset; Phase 10 CI matrix engine versions are tracked separately (OD-031). Pending OD-002 and OD-030. |
| P-003 | Use a pragmatic service-oriented architecture with a fixed internal `Comment` model, `CommentBuilder`, focused services, events, exceptions, and a status enum. No Clean Architecture or DDD layers. |
| P-004 | Proposed `comments` schema in `docs/DATABASE.md`: polymorphic commentable and author columns supporting Integer/UUID/ULID keys, nullable guest fields including guest ownership identifier storage, `parent_id`, plain-text `content`, `status`, `position`, `edited_at`, optional IP/User-Agent columns, timestamps, and soft deletes. Pending OD-003, OD-005, OD-007, OD-008, OD-010, OD-016, OD-017, OD-021, OD-026. |
| P-005 | Proposed event list: vetoable `CommentCreating`, `CommentUpdating`, `CommentDeleting`; after-commit `CommentCreated`, `CommentUpdated`, `CommentDeleted`, `ParentChanged`, `StatusChanged`, `Reordered`. Pending OD-018. |
| P-006 | Proposed hierarchy details following the reference: nullable self-referencing `parent_id` with `restrictOnDelete`; roots depth `0`; descendants depth-first pre-order ordered by `position` then `id`; breadcrumbs root-to-self inclusive; ordering scoped to commentable and parent; positions normalized to `0..n-1`; iterative PHP traversal with portable queries and no recursive CTEs; restore restores only the targeted comment. Pending OD-017 and OD-023. |
| P-007 | Availability integration: host-owned storage exposed through an extensible contract or resolver, with no package settings table (confirmed by D-038). Exact contract/resolver shape and default behavior pending OD-009. |
| P-008 | Proposed author mechanism: polymorphic author columns plus guest fields; a `CommentAuthor` contract for resolving the current author name; configurable author model allowlist; guest ownership identifier integration mechanism (D-037). Pending OD-007 and OD-008. |
| P-009 | Proposed CAPTCHA mechanism: a `CaptchaVerifier` contract bound by the host; invoked during comment creation when configured; failure raises a domain exception. Pending OD-016. |
| P-010 | Proposed abuse protection checks run in the creation path; rate limits use a configurable storage strategy; duplicate prevention and reply limits are configurable. Pending OD-016. |
| P-011 | Proposed query API: `CommentBuilder` extends Eloquent's `Builder`; general queries are unordered unless ordered; tree helpers reuse the hierarchy service; text search uses portable SQL; no external search engine. Pending OD-012 through OD-015. |
| P-012 | Proposed IP/User-Agent capture accepts explicit values supplied by the host/controller rather than assuming an HTTP layer in the package. Pending OD-020. |
| P-013 | No cache layer in version one. Query performance relies on indexes and portable queries. |
| P-014 | Proposed Composer runtime dependency approach: require only the needed `illuminate/*` components rather than `laravel/framework`; exact component list and constraints pending OD-030. |

## Open decisions

These decisions are missing from the confirmed requirements and must be resolved before the dependent phase is implemented. Do not silently assume an answer.

| ID | Open decision | Relevant phase | Options / notes |
|---|---|---|---|
| OD-001 | Package identity: Composer name, namespace, config filename, config publish tag, provider name, facade name reservation. | 01 | Proposed in P-001 following the reference package. Needs explicit approval. |
| OD-002 | Phase 01 platform and tooling baseline: PHP/Laravel version constraints, Pest/Testbench/PHPStan/Larastan/Pint versions, and PHPStan level. | 01 | Proposed in P-002 following the reference package. Phase 10 CI matrix engine versions are tracked separately in OD-031. |
| OD-003 | Default initial status when `initial_status` is not configured. | 02, 05 | Likely `pending`, but not confirmed. Also confirm whether an explicit initial status can be supplied per create call. Domain config/validation is introduced in Phase 02/05, not Phase 01. |
| OD-004 | Default minimum and maximum content length; behavior when maximum is `0` or omitted. | 02 | Must be validated when the comment-domain configuration is introduced in Phase 02; not required in Phase 01. |
| OD-005 | Maximum-depth semantics and default: whether roots are depth `0` and whether max depth is a depth value or a number of reply levels; whether unlimited is representable. | 04 | Reference uses root depth `0`. Default value not confirmed. Domain config/validation is introduced in Phase 04, not Phase 01. |
| OD-006 | Defaults for guest commenting enabled/disabled and IP/User-Agent collection enabled/disabled. | 03 | Must be explicit in config and validated when author/guest configuration is introduced in Phase 03; not required in Phase 01. |
| OD-007 | Author model configuration and name resolution: single vs multiple author models, allowlist or contract, how current name is resolved, how author is passed on create, whether mixed author/guest input is rejected, behavior for soft-deleted author accounts. | 03 | Proposed contract in P-008. |
| OD-008 | Guest ownership and author-owned operation integration details: exact guest identifier format/storage, how the host supplies and updates it, how the package validates ownership, the integration contract/resolver shape, and whether package methods enforce ownership or expose status-gated helpers. | 03, 05 | Secure guest ownership is confirmed (D-037): host generates/manages a secure persistent identifier; package provides an integration mechanism to receive/use it. Technical integration details remain open. |
| OD-009 | Availability integration details: exact contract vs resolver shape, default behavior when no resolver/contract is configured, and how availability is checked for replies and management operations. | 03, 05 | Host-owned storage, extensible contract/resolver, and no dedicated settings table are confirmed (D-038). Technical shape remains open. |
| OD-010 | Polymorphic key schema strategy for Integer, UUID, and ULID support: column types, indexes, morph maps, and migration strategy across MySQL, MariaDB, PostgreSQL, and SQLite. | 02, 10 | Support for Integer, UUID, and ULID keys is confirmed (D-036); the package must not rely on an integer-only schema. Exact schema and compatibility strategy remain open. |
| OD-011 | Status transition rules: any-to-any moderation transitions vs a restricted transition matrix; which roles/operations may perform which transitions. | 05 | Host owns authorization; package needs deterministic behavior. |
| OD-012 | Default query visibility: whether general queries return all statuses or only publicly visible comments; how management queries opt out; whether soft-deleted ancestors hide descendants. | 05, 06 | Public visibility rule is confirmed; default query behavior is not. |
| OD-013 | Text search semantics: substring vs token matching, case sensitivity, escaping wildcards, multi-word behavior, and portability across four engines. | 06 | No external search engine allowed. |
| OD-014 | Tree result mode: return shape (nested collections/arrays), ordering, whether non-visible comments are pruned, and pagination semantics. | 06 | Flat mode is also required. |
| OD-015 | Sorting defaults and tie-breakers for flat and tree modes; which timestamp columns are valid sort keys and default direction. | 06 | Confirmed sortable columns: `created_at`, `updated_at`. |
| OD-016 | Abuse protection details: rate-limit storage (Laravel RateLimiter/cache vs database count), guest rate-limit keying using the host-provided guest identifier, duplicate definition and window, reply-limit definition (per comment/author/time), CAPTCHA contract shape and invocation point, failure exception, whether soft-deleted comments count, and all default limits. | 07 | No mandatory external service. No mandatory cache layer without justification. |
| OD-017 | Deletion and hierarchy edge semantics: whether `restrict`/`promote` consider soft-deleted children; whether force cascade includes trashed descendants; whether restore is allowed with a trashed parent; whether author deletion obeys child policies; max-depth enforcement on move for a whole subtree; parent relation resolving trashed parents. | 04, 05 | Proposed reference-compatible semantics in P-006. |
| OD-018 | Event list, names, payloads, and granularity: whether restore emits events; whether author-owned and management operations emit the same events; whether move has a vetoable pre-event; cascade event granularity; idempotent no-op rules. | 08 | Must follow Taxonomy architecture and conventions; adaptation requires approval. |
| OD-019 | Management API details: count scope and filters, listing deleted comments behavior, pagination defaults, whether management methods provide authorization hooks or only delegate to host authorization. | 09 | No UI or auth implementation. |
| OD-020 | IP/User-Agent capture source: explicit attributes vs request resolution; privacy, retention, and hashing/truncation policy. | 03 | Collection is optional and configurable. Proposed explicit attributes in P-012. |
| OD-021 | Soft-delete configurability: whether soft deletes are always enabled or can be disabled by configuration. | 02 | Confirmed: soft delete is the default deletion behavior. |
| OD-022 | Commentable integration: whether the commentable contract/trait is optional or mandatory, whether commentable models are allowlisted, and whether commentable existence is validated on create. | 03 | "Any Eloquent model" is confirmed. |
| OD-023 | Whether a comment can be moved/reparented to a different commentable record or only within the same commentable. | 04 | Proposal: same commentable only. |
| OD-024 | Editing semantics: whether moderation edits also set `edited_at`; whether editing resets status or preserves it; whether author edits are restricted to content only. | 05 | Confirmed: no revision history; author edits only while pending. |
| OD-025 | Initial status `approved`: whether it bypasses moderation and is immediately publicly visible subject to ancestor visibility. | 05 | Confirmed: initial status is configurable; visibility rule still applies. |
| OD-026 | Commentable record deletion behavior: leave orphaned comments, require host cleanup, provide package cleanup API, or integrate with host model events. | 02–04 | Not specified in confirmed requirements. Polymorphic relations have no FK to commentable. |
| OD-027 | Bulk operations: whether bulk create/update/delete/restore/moderate operations are out of version one or part of the management API. | 09 | Roadmap has no bulk phase; do not add them without approval. |
| OD-028 | Whether comment availability is required to be enforced for replies as well as top-level comments, and whether closing affects management/author operations. | 03, 05 | Existing comments remain visible and manageable when closed. |
| OD-029 | Package license and complete Composer metadata (license value, author, homepage, support links if required). | 01 | Must be resolved before Phase 01 implementation so `composer validate --strict` can pass. |
| OD-030 | Composer runtime dependency strategy: `illuminate/*` components versus `laravel/framework`, exact runtime component list, and compatible version constraints. | 01 | Proposed in P-014. Must be resolved before Phase 01 implementation. |
| OD-031 | Phase 10 CI matrix engine versions and CI job layout for MySQL, MariaDB, PostgreSQL, and SQLite. | 10 | Separate from Phase 01 platform/tooling baseline (OD-002). |

## Architectural review findings

### Contradictions and ambiguities found

- Author-owned rules require identifying the author, but the package implements no authentication. The host supplies the identity; guest ownership uses the confirmed host-managed secure persistent guest identifier (D-037), while the exact integration API remains open (OD-008).
- Rate limiting and duplicate prevention are "per author", but guests have no account. Guest rate-limit keying must use the host-provided guest identifier; exact keying and storage remain open (OD-016).
- Comment availability is confirmed as host-stored and exposed through an extensible contract or resolver with no dedicated settings table (D-038); the exact contract/resolver shape and reply behavior remain open (OD-009, OD-028).
- The package supports comments on any Eloquent model and must support Integer, UUID, and ULID keys for Commentable and Author models without an integer-only schema (D-036); the exact portable schema/index strategy remains open (OD-010).
- Public visibility depends on ancestors, while parent status changes do not cascade to children. Visibility must be computed dynamically; default query visibility is unspecified (OD-012).
- Soft delete is default and restore does not restore descendants, but deletion-policy behavior for soft-deleted children and trashed parents is unspecified (OD-017).
- Statuses are fixed and transitions are mentioned in Phase 05 scope, but the allowed transition rules are unspecified (OD-011).
- Notifications are out of scope, but events must support host notifications; event list and payloads are unspecified (OD-018).
- Commentable record deletion behavior is unspecified; orphaned comments are a data-integrity risk (OD-026).
- Bulk operations are not in the approved roadmap but are not listed in the explicit exclusions; scope must be confirmed (OD-027).

### Dependencies between features

- Author integration and commentable relationships depend on the database schema and model.
- Availability behavior depends on the commentable integration decision.
- Hierarchy depends on commentable scoping and soft deletes.
- Visibility depends on hierarchy traversal and statuses.
- Author-owned operations depend on author identity and lifecycle status rules.
- Deletion policies depend on hierarchy traversal and soft-delete semantics.
- Abuse protection depends on author identity and hierarchy (reply limits).
- Events wrap lifecycle, hierarchy, and deletion operations and depend on transaction boundaries.
- Management API composes query, lifecycle, hierarchy, and deletion services.
- Query API depends on visibility and hierarchy traversal.
- Database compatibility and quality verification must come after all core behavior exists.
- Documentation and release readiness must come last.

### Risks

- Ancestor visibility checks can be expensive without caching; no cache layer is planned for version one.
- Polymorphic author/commentable references have no foreign keys, so orphaned comments are possible.
- Guest abuse protection may be weak without IP collection or host-provided identity.
- Soft-deleted ancestors and descendants can create subtle visibility and restore behavior; explicit rules are required.
- Event after-commit semantics must be tested with real transactions and rollbacks on all engines.
- Cross-engine search, deletion ordering, and index behavior require CI evidence.
- Mixed Integer, UUID, and ULID polymorphic keys require a portable schema and index strategy; the exact strategy is unresolved.
- Guest ownership depends on the host reliably generating, persisting, and supplying a secure guest identifier; the package integration API and storage are unresolved.
- No bulk operations phase exists; adding bulk APIs later would require explicit scope approval.

### Phase 01 provisional implementation assumptions (pending approval)

Phase 01 implementation used the following proposed values because the corresponding open decisions were not yet approved. They are implementation assumptions, not silently approved decisions, and require explicit confirmation:

- Package identity (OD-001) follows P-001: Composer name `sohrabazinfar/laravel-comment`, namespace `SohrabAzinfar\Comment`, config file `comment.php`, publish tag `comment-config`, provider `CommentServiceProvider`, facade `SohrabAzinfar\Comment\Facades\Comment`.
- Platform/tooling baseline (OD-002) follows P-002: PHP `^8.4`, Illuminate `^13.0`, Pest `^5.3`, Orchestra Testbench `^11.3`, Larastan `^3.15`, Laravel Pint `^1.32`, PHPStan level 6.
- Runtime dependency strategy (OD-030) follows P-014: `illuminate/contracts` and `illuminate/support` only in Phase 01; no `laravel/framework` runtime dependency.
- License (OD-029) is provisionally set to MIT in `composer.json` so `composer validate --strict` can pass. The license value requires explicit approval.
- Phase 10 CI matrix versions (OD-031) were not implemented in Phase 01.

### Phase ownership clarifications

- Phase 01 owns package foundation, Composer metadata, minimal provider/config bootstrapping, the public Facade and lightweight Manager, base testing infrastructure, and static analysis/code-style tooling. It does not own domain configuration schemas or domain-specific validation.
- Phase 02/03/04/05/07 introduce their own domain configuration keys and validation as their features are implemented.
- Phase 06 extends the existing facade/manager with the public query API; Phase 09 extends it with management operations.
- Phase 08 owns lifecycle events and transaction/event semantics; Phase 01 creates no event infrastructure.
- Phase 10 owns the CI database matrix and cross-engine compatibility verification; Phase 01 does not add the CI matrix.
- Phase 11 owns complete documentation, public API review, and release readiness.

### Host versus package responsibilities

| Concern | Package | Host application |
|---|---|---|
| Authentication / authorization | None | Owns users, guards, policies, permissions |
| Comment storage and rules | Owns | Integrates |
| Commentable models | Supports polymorphically | Owns models and persistence |
| Author models and display names | Provides contract/resolution | Owns author models and name implementation |
| Comment availability persistence | Provides extensible contract/resolver; no settings table | Owns storage of open/closed state per commentable |
| Guest ownership identifier | Provides integration mechanism to receive/use identifier | Generates and manages secure persistent guest identifier |
| CAPTCHA | Provides contract/invocation | Provides driver/service |
| Notifications | Dispatches events | Implements listeners/notifications |
| IP/User-Agent capture | Optionally stores | Captures values and owns privacy policy |
| UI / routes / admin | None | Owns if desired |
| Commentable deletion cleanup | Depends on OD-026 | Likely owns cleanup unless package API approved |
