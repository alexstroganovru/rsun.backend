<?php

declare(strict_types=1);

namespace Http\Admin\Module\MoonShine\Resources\Shop\Brand;

use Http\Admin\Module\Enums\Contracts\SubgroupEnumContract;
use Http\Admin\Module\Enums\ShopSubgroupEnum;
use Http\Admin\Module\MoonShine\Resources\Shop\AbstractShopResource;
use Illuminate\Pagination\LengthAwarePaginator;
use MoonShine\MenuManager\Attributes\Group;
use MoonShine\MenuManager\Attributes\Order;
use MoonShine\MenuManager\Attributes\SkipMenu;
use MoonShine\Support\Attributes\Icon;
use Shop\Brand\Module\Data\Brand\CreateBrandData;
use Shop\Brand\Module\Data\Brand\UpdateBrandData;
use Shop\Brand\Module\Entities\Brand;

#[Icon('briefcase')]
#[Group('admin.pages.shop.title', 'shopping-bag', translatable: true)]
#[Order(4)]
#[SkipMenu]
final class BrandShopResource extends AbstractShopResource
{
    public string $model = Brand::class;

    public SubgroupEnumContract|ShopSubgroupEnum $subgroup = ShopSubgroupEnum::BRAND;

    protected function queryItemList(): LengthAwarePaginator
    {
        return $this->getService()->getBrandList();
    }

    protected function queryItem(): Brand
    {
        return $this->getService()->getBrand($this->getItemID());
    }

    protected function queryCreateItem(array $data): Brand
    {
        return $this->getService()->addBrand(CreateBrandData::from($data));
    }

    protected function queryUpdateItem(array $data): Brand
    {
        $brand = $this->getService()->getBrand($this->getItemID());

        return $this->getService()->brand($brand)->update(UpdateBrandData::from($data));
    }

    protected function queryDeleteItem(): void
    {
        $brand = $this->getService()->getBrand($this->getItemID());

        $this->getService()->brand($brand)->delete();
    }
}
