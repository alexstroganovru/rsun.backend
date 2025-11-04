<?php

declare(strict_types=1);

namespace App\Enums\Contracts;

/**
 * @property string $name
 * @property int|string $value
 */
interface EnumContract
{
    public static function fromSlug(string $slug): self;

    public function getSlug(): string;
}
