<?php

declare(strict_types=1);

namespace SohrabAzinfar\Comment\Facades;

use Illuminate\Support\Facades\Facade;
use SohrabAzinfar\Comment\Services\CommentManager;

/**
 * @see CommentManager
 */
final class Comment extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return CommentManager::class;
    }
}
