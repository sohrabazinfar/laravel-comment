# Public API — Proposed Expectations

> **Status: proposed, not finalized.** This document describes intended developer-facing capabilities and illustrative shapes. No signatures are approved contracts. Final class names, namespaces, method signatures, payloads, and exceptions must be approved in the relevant phase and documented after implementation. Do not expose speculative APIs as finalized.

## Entry points (proposed)

- Facade: `SohrabAzinfar\Comment\Facades\Comment` (name/namespace pending OD-001). The Facade and lightweight Manager are part of the Phase 01 foundation (D-044); Phase 06 extends them with the query API and Phase 09 extends them with management operations.
- Trait: `SohrabAzinfar\Comment\Concerns\HasComments` for commentable models.
- Contract: `SohrabAzinfar\Comment\Contracts\Commentable` (optional/mandatory status pending OD-022), including or paired with an extensible availability contract/resolver (exact shape pending OD-009).
- Author contract: `SohrabAzinfar\Comment\Contracts\CommentAuthor` (pending OD-007).
- Guest identity integration: proposed contract/resolver for receiving and using the host-generated secure persistent guest identifier (exact shape pending OD-008).
- CAPTCHA contract: `SohrabAzinfar\Comment\Contracts\CaptchaVerifier` (pending OD-016).
- Model: `SohrabAzinfar\Comment\Models\Comment` (fixed internal model).
- Builder: `SohrabAzinfar\Comment\Builders\CommentBuilder` extends Eloquent's `Builder`.

## Model relationships

Illustrative usage:

```php
// Commentable model
class Post extends Model
{
    use HasComments;
}

$post->comments();          // MorphMany<Comment>
$comment->commentable();    // MorphTo
$comment->author();         // MorphTo (nullable)
$comment->parent();         // BelongsTo<Comment>
$comment->children();       // HasMany<Comment>
```

Notes:

- `comments()` excludes soft-deleted comments by default through Eloquent soft deletes.
- The author relation resolves to `null` when the author account no longer exists.
- Commentable and author relations must support Integer, UUID, and ULID primary keys (D-036). Exact polymorphic key handling is pending OD-010.
- Ancestors, descendants, depth, and breadcrumbs are provided through hierarchy operations, not stored relations.
- Whether a commentable contract is required is open (OD-022).

## Comment creation and update (proposed)

```php
use SohrabAzinfar\Comment\Services\CommentService;

$comments = app(CommentService::class);

$comment = $comments->create([
    'commentable' => $post,              // or commentable_type/commentable_id
    'author' => $user,                   // registered author, or guest fields
    'guest_name' => 'Guest Name',        // when guest commenting is enabled
    'guest_email' => 'guest@example.com',// optional
    'content' => 'Plain text comment',
    'parent_id' => $parentComment?->id,  // optional reply
]);
```

Proposed service capabilities:

- `create(array $attributes): Comment`
- `find(int|string $id): ?Comment`
- `findOrFail(int|string $id): Comment`
- `update(Comment $comment, array $attributes): Comment`

Open questions:

- How the author is supplied and how guest vs registered input is validated (OD-007).
- How the host supplies the secure persistent guest identifier for guest ownership (OD-008).
- Whether parent validation occurs here or in the hierarchy service (Phase 02/04 boundary).
- How IP/User-Agent are supplied (OD-020).
- Whether creation accepts an initial status override (OD-025).

## Query API (proposed)

Illustrative usage:

```php
use SohrabAzinfar\Comment\Facades\Comment;

$comments = Comment::query()
    ->whereCommentable($post)
    ->whereStatus('approved')
    ->whereParent(null)
    ->orderByCreatedAt('desc')
    ->paginate(20);
```

Proposed `CommentBuilder` capabilities:

| Capability | Proposed shape |
|---|---|
| Commentable filter | `whereCommentable(Model\|string $type, int\|string|null $id = null)` supporting Integer, UUID, and ULID keys |
| Status filter | `whereStatus(CommentStatus\|string $status)` |
| Author filter | `whereAuthor(Model\|string $type, int\|string|null $id = null)` / guest filter, supporting Integer, UUID, and ULID author keys |
| Parent filter | `whereParent(Comment\|int\|string|null $parent)` |
| Text search | `search(string $term)` |
| Public visibility | `visible()` or equivalent approved scope |
| Roots | `roots()` |
| Children | `childrenOf(Comment\|int\|string $comment)` |
| Ancestors | `ancestorsOf(Comment\|int\|string $comment)` |
| Descendants | `descendantsOf(Comment\|int\|string $comment)` |
| Sorting | `orderByCreatedAt()`, `orderByUpdatedAt()` plus Eloquent `orderBy()` |
| Pagination | `paginate()`, `simplePaginate()` |
| Flat/tree results | `flat()` / `tree()` or approved equivalents |
| Soft-deleted rows | `withTrashed()`, `onlyTrashed()` |

Open questions:

- Default visibility behavior of general queries (OD-012).
- Text search semantics and case sensitivity (OD-013).
- Tree result shape, ordering, and pagination (OD-014).
- Sorting defaults and tie-breakers (OD-015).
- Whether cursor pagination is supported for custom tree ordering.

## Lifecycle and moderation (proposed)

Illustrative operations:

```php
$lifecycle = app(CommentLifecycleService::class);

$lifecycle->approve($comment);
$lifecycle->reject($comment);
$lifecycle->markAsSpam($comment);
$lifecycle->hide($comment);
$lifecycle->setStatus($comment, 'approved');
$lifecycle->edit($comment, ['content' => 'Updated plain text']);
```

Proposed rules:

- Statuses are fixed: `pending`, `approved`, `rejected`, `spam`, `hidden`.
- Allowed transitions are open (OD-011).
- Editing sets `edited_at` and stores no history.
- Public visibility requires an approved comment and approved ancestors.
- Changing a parent's status does not change child statuses.
- Management/moderator operations may edit or moderate comments regardless of status, subject to host authorization.
- Whether editing resets status or changes `edited_at` semantics is open (OD-024).

## Author-owned operations (proposed)

Illustrative shapes:

```php
$lifecycle->editAsAuthor($comment, $authorIdentity, ['content' => 'Updated']);
$lifecycle->deleteAsAuthor($comment, $authorIdentity);
$lifecycle->canBeEditedByAuthor($comment, $authorIdentity);
$lifecycle->canBeDeletedByAuthor($comment, $authorIdentity);
```

Proposed rules:

- Authors may edit or delete their own comments only while status is `pending`.
- These are package behavior rules, not a replacement for host authorization.
- The host application decides who is allowed to perform operations and supplies the author identity.
- Secure guest ownership is confirmed: the host generates and manages a secure, persistent guest identifier, and the package provides an integration mechanism to receive and use it (D-037). The exact identifier format, storage, and author-owned API shape are open (OD-008).
- Whether author deletion obeys child deletion policies is open (OD-017).

## Hierarchy operations (proposed)

Illustrative shapes:

```php
$hierarchy = app(CommentHierarchyService::class);

$hierarchy->parentOf($comment);
$hierarchy->childrenOf($comment);
$hierarchy->roots($post);
$hierarchy->ancestors($comment);
$hierarchy->descendants($comment);
$hierarchy->depth($comment);
$hierarchy->breadcrumbs($comment);
$hierarchy->move($comment, $newParent, $position);
$hierarchy->reorder($post, $parentId, $orderedIds);
```

Proposed rules:

- Adjacency-list hierarchy following the reference approach.
- Roots have depth `0`; breadcrumbs are root-to-self inclusive; descendants are depth-first pre-order ordered by `position` then `id`.
- Moving and reordering prevent cycles and enforce maximum depth.
- Ordering is scoped to the commentable and parent; positions normalize to `0..n-1`.
- Multi-step operations run in transactions.
- Cross-commentable moves are open (OD-023).

## Management API (proposed)

Proposed capabilities:

- List comments, including deleted comments (`withTrashed`, `onlyTrashed`).
- Filter by status, author, commentable model/record, parent, and text search.
- Paginate results.
- Edit and moderate comments regardless of author status rules.
- Delete, restore, and force-delete comments through the deletion service.
- Manage hierarchy and replies (move, reorder, delete replies).
- Count comments by status.
- No management UI, routes, or controllers.
- Host application owns authorization for all management operations.

Open questions:

- Count scope and filter support (OD-019).
- Whether bulk operations are part of version one (OD-027).
- Authorization hook expectations (OD-019).

## Deletion operations (proposed)

```php
$deletion = app(CommentDeletionService::class);

$deletion->delete($comment);       // applies child deletion policy; soft delete by default
$deletion->restore($comment);      // restores only the targeted comment
$deletion->forceDelete($comment);  // permanent deletion; applies child policy
```

Proposed rules:

- Default deletion policy is `restrict`.
- Policies: `restrict`, `cascade`, `promote`.
- Restoring a parent does not automatically restore descendants.
- Direct Eloquent `delete()`/`forceDelete()` bypass package policies and are unsupported for policy-aware deletion.
- Deleting a comment never deletes the commentable or author model.

## Abuse protection (proposed)

- Configurable rate limiting per author and time period.
- Configurable duplicate comment prevention.
- Configurable reply limits.
- CAPTCHA through `CaptchaVerifier` contract/driver.
- No mandatory external CAPTCHA service.
- Abuse checks run during comment creation (and reply creation where applicable).
- Guest rate limiting and duplicate prevention use the host-provided secure persistent guest identifier (D-037).

Open questions: rate-limit storage, guest rate-limit keying, duplicate definition, reply-limit definition, CAPTCHA contract shape and failure behavior, and defaults (OD-016).

## Comment availability (proposed)

Availability state is stored by the host application. The package provides an extensible contract or resolver to check availability and must not introduce a dedicated settings table (D-038). The exact contract/resolver shape is open (OD-009).

```php
// Illustrative only; exact contract/resolver shape is open (OD-009).
interface CommentAvailabilityResolver
{
    public function commentsAreOpen(Model $commentable): bool;
}
```

Proposed rules:

- Availability is per commentable record.
- The host application owns persistence of open/closed state.
- The package checks availability through the approved contract/resolver.
- Existing comments remain visible and manageable when closed.
- Whether closing blocks replies is open (OD-009/OD-028).
- No settings table or package-owned availability persistence is allowed.

## Authors and display names (proposed)

```php
// Illustrative host contract; exact shape is open (OD-007).
interface CommentAuthor
{
    public function commentAuthorName(): string;
}
```

Proposed rules:

- Registered author names are resolved from the current author record, not a stored snapshot.
- Guest names are stored because guests have no account.
- Secure guest ownership uses a host-generated, host-managed, secure persistent guest identifier received through the package integration mechanism (D-037).
- If an author account is deleted, comments remain and the author relation resolves to `null`.
- The host application can display `Deleted User` for an unavailable author.
- Author models may use Integer, UUID, or ULID primary keys (D-036).
- How multiple author models are configured and the exact guest identifier integration API are open (OD-007, OD-008).

## Events (proposed)

Following the reference package's event architecture, adapted to Comment and pending OD-018:

### Vetoable pre-operation events

- `CommentCreating` — attributes payload.
- `CommentUpdating` — comment and attributes payload.
- `CommentDeleting` — comment and force flag payload.

Calling `cancel()` on a vetoable event prevents the operation and throws an operation-vetoed exception. No post-operation event is emitted.

### Post-operation events

All post-operation events implement `Illuminate\Contracts\Events\ShouldDispatchAfterCommit`:

- `CommentCreated` — comment.
- `CommentUpdated` — comment and attributes.
- `CommentDeleted` — comment and force flag.
- `ParentChanged` — comment, old parent ID, new parent ID.
- `StatusChanged` — comment, old status, new status.
- `Reordered` — commentable scope, parent ID, ordered IDs.

Proposed dispatch rules:

- Pre-operation events are dispatched before persistence; post-operation events are dispatched after the service transaction returns and are deferred until the outermost commit.
- Rolled-back operations emit no post-operation events.
- Cascade deletion emits one deletion event for the requested comment, not one per descendant.
- Idempotent no-ops emit no events.
- Restore and query operations emit no package events (pending OD-018).
- Listener exceptions propagate; listeners remain application-owned.
- No notifications or package listeners are shipped.

## Exceptions (proposed)

Illustrative exception types; final names require approval:

- `InvalidConfigurationException` — invalid package configuration.
- `CommentNotFoundException` — missing comment.
- `InvalidCommentException` — invalid content, author/guest data, or status.
- `InvalidParentException` — missing/invalid parent or deletion restriction.
- `CircularHierarchyException` — move would create a cycle.
- `MaxDepthExceededException` — hierarchy depth limit exceeded.
- `OperationVetoedException` — a pre-operation event cancelled the operation.
- `CommentNotEditableException` / `CommentNotDeletableException` — author-owned rule violation.
- `DuplicateCommentException` — duplicate prevention triggered.
- `AbuseLimitExceededException` — rate or reply limit exceeded.
- `CaptchaVerificationException` — CAPTCHA verification failed.
- `CommentableUnavailableException` — commenting is closed for the commentable.

Do not add a public method for every internal helper. Keep exceptions distinct for meaningful failure conditions.

## API design principles

- Readable and IDE-friendly.
- Strong parameter and return types where practical.
- Integrate with Eloquent and Laravel conventions.
- Predictable exceptions.
- No duplicated business rules between facade, trait, query builder, and services.
- Document stable public APIs and avoid exposing internal implementation classes.
- Do not treat this document as a finalized contract; update it as each phase is approved and implemented.
