<?php

declare(strict_types=1);

namespace Http\Admin\Module\Services\Shop;

use Http\Admin\Module\Repositories\Contracts\Shop\AdminShopProductHttpRepositoryContract;
use Http\Admin\Module\Services\AbstractService;
use Http\Admin\Module\Services\Contracts\Shop\AdminShopProductHttpServiceContract;
use Shop\Product\Module\Data\Product\UpdateProductData;
use Shop\Product\Module\Entities\Product;
use Shop\Product\Module\Services\Contracts\ProductServiceContract;
use Shop\Product\Module\Services\ProductManager;

class AdminShopProductHttpService extends AbstractService implements AdminShopProductHttpServiceContract
{
    private ProductServiceContract $service;

    public function __construct(
        private readonly Product $product,
        private readonly AdminShopProductHttpRepositoryContract $repository
    ) {
        $this->service = ProductManager::service($this->product);
    }

    public function update(UpdateProductData $data): Product
    {
        return $this->service->update($data, refresh: true)->get();
    }

    public function delete(): void
    {
        $this->service->delete();
    }
}
