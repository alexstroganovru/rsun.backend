<?php

declare(strict_types=1);

namespace App\Data;

use Spatie\LaravelData\Data as BaseData;

abstract class AbstractData extends BaseData
{
    public function clone(): self
    {
        return self::from($this);
    }
}
