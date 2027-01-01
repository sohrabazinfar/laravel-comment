<?php

declare(strict_types=1);

use SohrabAzinfar\Comment\Facades\Comment;
use SohrabAzinfar\Comment\Services\CommentManager;

beforeEach(function () {
    Comment::clearResolvedInstances();
});

it('resolves the manager through the Laravel container', function () {
    expect(Comment::getFacadeRoot())->toBeInstanceOf(CommentManager::class)
        ->and(Comment::getFacadeRoot())->toBe(app(CommentManager::class));
});

it('registers the manager as a singleton', function () {
    expect(app(CommentManager::class))->toBe(app(CommentManager::class));
});
