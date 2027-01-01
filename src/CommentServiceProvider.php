<?php

declare(strict_types=1);

namespace SohrabAzinfar\Comment;

use Illuminate\Contracts\Config\Repository;
use Illuminate\Support\ServiceProvider;
use SohrabAzinfar\Comment\Services\CommentManager;
use SohrabAzinfar\Comment\Support\ConfigValidator;

final class CommentServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/comment.php', 'comment');

        $this->app->singleton(CommentManager::class);
    }

    public function boot(): void
    {
        $config = $this->app->make(Repository::class);

        ConfigValidator::validate($config->get('comment'));

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/comment.php' => $this->app->configPath('comment.php'),
            ], 'comment-config');
        }
    }
}
