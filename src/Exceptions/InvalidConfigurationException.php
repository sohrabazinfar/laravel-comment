<?php

declare(strict_types=1);

namespace SohrabAzinfar\Comment\Exceptions;

use InvalidArgumentException;

final class InvalidConfigurationException extends InvalidArgumentException
{
    public static function expected(string $path, string $expected, mixed $actual): self
    {
        return new self(sprintf(
            'Invalid comment configuration at [%s]: expected %s, got %s.',
            $path,
            $expected,
            get_debug_type($actual),
        ));
    }
}
