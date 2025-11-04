<?php

declare(strict_types=1);

namespace App\Models\Contracts;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

interface HasStatus
{
    public function statusList(): HasMany;

    public function lastStatus(): HasOne;
}
