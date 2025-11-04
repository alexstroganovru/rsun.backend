<?php

declare(strict_types=1);

namespace Http\Admin\Module\Repositories\Shop;

use Http\Admin\Module\Repositories\AbstractRepository;
use Http\Admin\Module\Repositories\Contracts\Shop\AdminShopBrandHttpRepositoryContract;
use Http\Admin\Module\Repositories\Contracts\Shop\AdminShopCategoryHttpRepositoryContract;
use Http\Admin\Module\Repositories\Contracts\Shop\AdminShopCouponHttpRepositoryContract;
use Http\Admin\Module\Repositories\Contracts\Shop\AdminShopDiscountHttpRepositoryContract;
use Http\Admin\Module\Repositories\Contracts\Shop\AdminShopHttpRepositoryContract;
use Http\Admin\Module\Repositories\Contracts\Shop\AdminShopProductHttpRepositoryContract;

final readonly class AdminShopHttpRepository extends AbstractRepository implements AdminShopHttpRepositoryContract
{
    public function __construct(
        public AdminShopCategoryHttpRepositoryContract $category,
        public AdminShopBrandHttpRepositoryContract $brand,
        public AdminShopProductHttpRepositoryContract $product,
        public AdminShopCouponHttpRepositoryContract $coupon,
        public AdminShopDiscountHttpRepositoryContract $discount
    ) {}

    public function category(): AdminShopCategoryHttpRepositoryContract
    {
        return $this->category;
    }

    public function brand(): AdminShopBrandHttpRepositoryContract
    {
        return $this->brand;
    }

    public function product(): AdminShopProductHttpRepositoryContract
    {
        return $this->product;
    }

    public function discount(): AdminShopDiscountHttpRepositoryContract
    {
        return $this->discount;
    }

    public function coupon(): AdminShopCouponHttpRepositoryContract
    {
        return $this->coupon;
    }
}
