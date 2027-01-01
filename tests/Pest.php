<?php

declare(strict_types=1);

use SohrabAzinfar\Comment\Tests\TestCase;

pest()->extend(TestCase::class)->in('Feature');
pest()->extend(TestCase::class)->in('Unit');
