<?php

declare(strict_types=1);

namespace Shop\Product\Module\Services\Contracts\Media;

interface ProductMediaServiceContract
{
    public function image(): ProductImageServiceContract;
}
