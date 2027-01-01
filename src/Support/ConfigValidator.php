<?php

declare(strict_types=1);

namespace SohrabAzinfar\Comment\Support;

use SohrabAzinfar\Comment\Exceptions\InvalidConfigurationException;

final class ConfigValidator
{
    public static function validate(mixed $config): void
    {
        if (! is_array($config)) {
            throw InvalidConfigurationException::expected('comment', 'an array', $config);
        }
    }
}
