<?php

declare(strict_types=1);

namespace Http\Admin\Module\MoonShine\Resources\Shop\Discount;

use Http\Admin\Module\Enums\Contracts\SubgroupEnumContract;
use Http\Admin\Module\Enums\ShopSubgroupEnum;
use Http\Admin\Module\MoonShine\Resources\Shop\AbstractShopResource;
use Illuminate\Pagination\LengthAwarePaginator;
use MoonShine\MenuManager\Attributes\Group;
use MoonShine\MenuManager\Attributes\Order;
use MoonShine\MenuManager\Attributes\SkipMenu;
use MoonShine\Support\Attributes\Icon;
use Shop\Discount\Module\Data\Discount\CreateDiscountData;
use Shop\Discount\Module\Data\Discount\UpdateDiscountData;
use Shop\Discount\Module\Entities\Discount;

#[Icon('receipt-percent')]
#[Group('admin.pages.shop.title', 'shopping-bag', translatable: true)]
#[Order(7)]
#[SkipMenu]
final class DiscountShopResource extends AbstractShopResource
{
    public string $model = Discount::class;

    public SubgroupEnumContract|ShopSubgroupEnum $subgroup = ShopSubgroupEnum::DISCOUNT;

    protected function queryItemList(): LengthAwarePaginator
    {
        return $this->getService()->getDiscountList();
    }

    protected function queryItem(): Discount
    {
        return $this->getService()->getDiscount($this->getItemID());
    }

    protected function queryCreateItem(array $data): Discount
    {
        return $this->getService()->addDiscount(CreateDiscountData::from($data));
    }

    protected function queryUpdateItem(array $data): Discount
    {
        $discount = $this->getService()->getDiscount($this->getItemID());

        return $this->getService()->discount($discount)->update(UpdateDiscountData::from($data));
    }

    protected function queryDeleteItem(): void
    {
        $discount = $this->getService()->getDiscount($this->getItemID());

        $this->getService()->discount($discount)->delete();
    }
}
