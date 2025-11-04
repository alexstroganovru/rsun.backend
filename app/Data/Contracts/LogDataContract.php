<?php

declare(strict_types=1);

namespace App\Data\Contracts;

use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Contracts\Support\Jsonable;

interface LogDataContract extends Arrayable, Jsonable {}
