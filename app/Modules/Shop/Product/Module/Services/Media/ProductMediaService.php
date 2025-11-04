<?php

declare(strict_types=1);

namespace Shop\Product\Module\Services\Media;

use Shop\Product\Module\Entities\Product;
use Shop\Product\Module\Services\AbstractService;
use Shop\Product\Module\Services\Contracts\Media\ProductImageServiceContract;
use Shop\Product\Module\Services\Contracts\Media\ProductMediaServiceContract;

final class ProductMediaService extends AbstractService implements ProductMediaServiceContract
{
    public function __construct(
        private readonly Product $product,
    ) {}

    public function image(): ProductImageServiceContract
    {
        return new ProductImageService($this->product);
    }
}
