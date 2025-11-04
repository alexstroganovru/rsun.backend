<?php

declare(strict_types=1);

namespace Http\Admin\Module\MoonShine\Resources\Shop;

use Http\Admin\Module\Enums\Contracts\SubgroupEnumContract;
use Http\Admin\Module\Enums\GroupEnum;
use Http\Admin\Module\Enums\ShopSubgroupEnum;
use Http\Admin\Module\MoonShine\Resources\AbstractCrudGroupResource;
use Http\Admin\Module\Services\Contracts\Shop\AdminShopHttpServiceContract;
use MoonShine\Contracts\Core\DependencyInjection\CoreContract;

abstract class AbstractShopResource extends AbstractCrudGroupResource
{
    public GroupEnum $group = GroupEnum::SHOP;

    public SubgroupEnumContract|ShopSubgroupEnum $subgroup;

    private readonly AdminShopHttpServiceContract $shopService;

    public function __construct(CoreContract $core)
    {
        parent::__construct($core);

        $this->shopService = $this->baseService->shop();
    }

    public function getService(): AdminShopHttpServiceContract
    {
        return $this->shopService;
    }
}
