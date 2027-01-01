<?php

declare(strict_types=1);

use SohrabAzinfar\Comment\Exceptions\InvalidConfigurationException;
use SohrabAzinfar\Comment\Support\ConfigValidator;

it('accepts an array configuration', function () {
    expect(fn () => ConfigValidator::validate([]))->not->toThrow(InvalidConfigurationException::class);
});

it('rejects a non-array configuration', function () {
    expect(fn () => ConfigValidator::validate('invalid'))
        ->toThrow(
            InvalidConfigurationException::class,
            'Invalid comment configuration at [comment]: expected an array, got string.',
        );
});
