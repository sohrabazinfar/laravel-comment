<?php

declare(strict_types=1);

namespace SohrabAzinfar\Comment\Tests;

use Illuminate\Foundation\Application;
use Orchestra\Testbench\TestCase as Orchestra;
use SohrabAzinfar\Comment\CommentServiceProvider;

abstract class TestCase extends Orchestra
{
    /**
     * @param  Application  $app
     * @return array<int, class-string>
     */
    protected function getPackageProviders($app): array
    {
        return [
            CommentServiceProvider::class,
        ];
    }
}
