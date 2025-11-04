<?php

declare(strict_types=1);

namespace Http\Admin\Module\Services\Shop;

use Http\Admin\Module\Repositories\Contracts\Shop\AdminShopDiscountHttpRepositoryContract;
use Http\Admin\Module\Services\AbstractService;
use Http\Admin\Module\Services\Contracts\Shop\AdminShopDiscountHttpServiceContract;
use Shop\Discount\Module\Data\Discount\UpdateDiscountData;
use Shop\Discount\Module\Entities\Discount;
use Shop\Discount\Module\Services\Contracts\DiscountServiceContract;
use Shop\Discount\Module\Services\DiscountManager;

class AdminShopDiscountHttpService extends AbstractService implements AdminShopDiscountHttpServiceContract
{
    private DiscountServiceContract $service;

    public function __construct(
        private readonly Discount $discount,
        private readonly AdminShopDiscountHttpRepositoryContract $repository
    ) {
        $this->service = DiscountManager::service($this->discount);
    }

    public function update(UpdateDiscountData $data): Discount
    {
        return $this->service->update($data, refresh: true)->get();
    }

    public function delete(): void
    {
        $this->service->delete();
    }
}
