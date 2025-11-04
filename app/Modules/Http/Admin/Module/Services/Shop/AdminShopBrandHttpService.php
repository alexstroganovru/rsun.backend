<?php

declare(strict_types=1);

namespace Http\Admin\Module\Services\Shop;

use Http\Admin\Module\Repositories\Contracts\Shop\AdminShopBrandHttpRepositoryContract;
use Http\Admin\Module\Services\AbstractService;
use Http\Admin\Module\Services\Contracts\Shop\AdminShopBrandHttpServiceContract;
use Shop\Brand\Module\Data\Brand\UpdateBrandData;
use Shop\Brand\Module\Entities\Brand;
use Shop\Brand\Module\Services\BrandManager;
use Shop\Brand\Module\Services\Contracts\BrandServiceContract;

class AdminShopBrandHttpService extends AbstractService implements AdminShopBrandHttpServiceContract
{
    private BrandServiceContract $service;

    public function __construct(
        private readonly Brand $brand,
        private readonly AdminShopBrandHttpRepositoryContract $repository
    ) {
        $this->service = BrandManager::service($this->brand);
    }

    public function update(UpdateBrandData $data): Brand
    {
        return $this->service->update($data, refresh: true)->get();
    }

    public function delete(): void
    {
        $this->service->delete();
    }
}
