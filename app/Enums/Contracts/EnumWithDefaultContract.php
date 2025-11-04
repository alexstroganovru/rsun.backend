<?php

declare(strict_types=1);

namespace App\Enums\Contracts;

interface EnumWithDefaultContract extends EnumContract
{
    public static function default(): self;
}
