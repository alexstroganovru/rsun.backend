<?php

declare(strict_types=1);

namespace App\Transformers;

abstract readonly class AbstractTransformer
{
    abstract public function transform();
}
