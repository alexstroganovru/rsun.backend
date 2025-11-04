<?php

declare(strict_types=1);

namespace App\Models\Traits;

trait HasAlias
{
    public function getAlias(): string
    {
        return self::MORPH_ALIAS;
    }
}
