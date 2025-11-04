<?php

declare(strict_types=1);

namespace Http\Admin\Module\MoonShine\Resources\Shop\Coupon;

use Http\Admin\Module\Enums\Contracts\SubgroupEnumContract;
use Http\Admin\Module\Enums\ShopSubgroupEnum;
use Http\Admin\Module\MoonShine\Resources\Shop\AbstractShopResource;
use Illuminate\Pagination\LengthAwarePaginator;
use MoonShine\MenuManager\Attributes\Group;
use MoonShine\MenuManager\Attributes\Order;
use MoonShine\MenuManager\Attributes\SkipMenu;
use MoonShine\Support\Attributes\Icon;
use Shop\Coupon\Module\Data\Coupon\CreateCouponData;
use Shop\Coupon\Module\Data\Coupon\UpdateCouponData;
use Shop\Coupon\Module\Entities\Coupon;

#[Icon('receipt-percent')]
#[Group('admin.pages.shop.title', 'shopping-bag', translatable: true)]
#[Order(6)]
#[SkipMenu]
final class CouponShopResource extends AbstractShopResource
{
    public string $model = Coupon::class;

    public SubgroupEnumContract|ShopSubgroupEnum $subgroup = ShopSubgroupEnum::COUPON;

    protected function queryItemList(): LengthAwarePaginator
    {
        return $this->getService()->getCouponList();
    }

    protected function queryItem(): Coupon
    {
        return $this->getService()->getCoupon($this->getItemID());
    }

    protected function queryCreateItem(array $data): Coupon
    {
        return $this->getService()->addCoupon(CreateCouponData::from($data));
    }

    protected function queryUpdateItem(array $data): Coupon
    {
        $coupon = $this->getService()->getCoupon($this->getItemID());

        return $this->getService()->coupon($coupon)->update(UpdateCouponData::from($data));
    }

    protected function queryDeleteItem(): void
    {
        $coupon = $this->getService()->getCoupon($this->getItemID());

        $this->getService()->coupon($coupon)->delete();
    }
}
