<?php

declare(strict_types=1);

namespace Shop\Product\Module\Services\Contracts;

use Shop\Product\Module\Data\Product\ChangeStatusProductData;
use Shop\Product\Module\Data\Product\UpdateProductData;
use Shop\Product\Module\Entities\Product;
use Shop\Product\Module\Services\Contracts\Media\ProductMediaServiceContract;

interface ProductServiceContract
{
    public function get(): Product;

    public function set(Product $product): self;

    public function refresh(): self;

    public function update(UpdateProductData $data, bool $refresh = false): self;

    public function delete(): void;

    public function changeStatus(ChangeStatusProductData $data, bool $refresh = false): self;

    // ---

    public function media(): ProductMediaServiceContract;
}
