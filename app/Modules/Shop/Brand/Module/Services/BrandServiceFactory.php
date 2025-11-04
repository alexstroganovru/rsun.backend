<?php

declare(strict_types=1);

namespace Shop\Brand\Module\Services;

use Shop\Brand\Module\Entities\Brand;
use Shop\Brand\Module\Services\Contracts\BrandServiceContract;

final class BrandServiceFactory
{
    private Brand $brand;

    public function withModel(Brand $brand): self
    {
        $this->brand = $brand;

        return $this;
    }

    public function make(): BrandServiceContract
    {
        return new BrandService($this->brand, BrandManager::repository());
        /*
        return app()->make(BrandServiceContract::class, [
            'brand' => $this->brand,
            'repository' => BrandManager::repository(),
        ]);
        // FIXME: NOT IDEAS WHY NOT WORKING
        */
    }
}
