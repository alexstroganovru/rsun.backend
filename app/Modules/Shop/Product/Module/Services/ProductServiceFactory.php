<?php

declare(strict_types=1);

namespace Shop\Product\Module\Services;

use Shop\Product\Module\Entities\Product;
use Shop\Product\Module\Services\Contracts\ProductServiceContract;

final class ProductServiceFactory
{
    private Product $product;

    public function withModel(Product $product): self
    {
        $this->product = $product;

        return $this;
    }

    public function make(): ProductServiceContract
    {
        return new ProductService($this->product, ProductManager::repository());
        /*
        return app()->make(ProductServiceContract::class, [
            'product' => $this->product,
            'repository' => ProductManager::repository(),
        ]);
        // FIXME: NOT IDEAS WHY NOT WORKING
        */
    }
}
