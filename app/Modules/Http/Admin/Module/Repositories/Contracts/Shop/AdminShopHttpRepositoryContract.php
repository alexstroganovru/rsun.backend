<?php

declare(strict_types=1);

namespace Http\Admin\Module\Repositories\Contracts\Shop;

interface AdminShopHttpRepositoryContract
{
    public function category(): AdminShopCategoryHttpRepositoryContract;

    public function brand(): AdminShopBrandHttpRepositoryContract;

    public function product(): AdminShopProductHttpRepositoryContract;

    public function discount(): AdminShopDiscountHttpRepositoryContract;

    public function coupon(): AdminShopCouponHttpRepositoryContract;
}
