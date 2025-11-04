<?php

declare(strict_types=1);

namespace App\Enums\Contracts;

use App\Data\Contracts\LogDataContract;

interface LogTypeContract extends EnumWithDefaultContract
{
    public function getData(array $attribute = []): array|LogDataContract;
}
