<?php

declare(strict_types=1);

use SohrabAzinfar\Comment\CommentServiceProvider;

it('merges the package configuration', function () {
    expect(config('comment'))->toBeArray();
});

it('registers the provider for package discovery', function () {
    $composer = json_decode((string) file_get_contents(__DIR__.'/../../composer.json'), true, 512, JSON_THROW_ON_ERROR);

    expect($composer)->toBeArray();

    $providers = data_get($composer, 'extra.laravel.providers');

    expect($providers)->toBeArray()->toContain(CommentServiceProvider::class);
});

it('exposes the configuration publish mapping', function () {
    $paths = CommentServiceProvider::pathsToPublish(CommentServiceProvider::class, 'comment-config');

    expect($paths)->not->toBeEmpty()
        ->and(array_map('realpath', array_keys($paths)))
        ->toContain(realpath(__DIR__.'/../../config/comment.php'))
        ->and(array_values($paths))->each->toEndWith('comment.php');
});
