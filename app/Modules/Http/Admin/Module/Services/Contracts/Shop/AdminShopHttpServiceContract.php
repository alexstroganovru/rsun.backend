<?php

declare(strict_types=1);

namespace Http\Admin\Module\Services\Contracts\Shop;

use Illuminate\Pagination\LengthAwarePaginator;
use Shop\Brand\Module\Data\Brand\CreateBrandData;
use Shop\Brand\Module\Entities\Brand;
use Shop\Category\Module\Data\Category\CreateCategoryData;
use Shop\Category\Module\Entities\Category;
use Shop\Coupon\Module\Data\Coupon\CreateCouponData;
use Shop\Coupon\Module\Entities\Coupon;
use Shop\Discount\Module\Data\Discount\CreateDiscountData;
use Shop\Discount\Module\Entities\Discount;
use Shop\Product\Module\Data\Product\CreateProductData;
use Shop\Product\Module\Entities\Product;

interface AdminShopHttpServiceContract
{
    /** @return LengthAwarePaginator<Category> */
    public function getCategoryList(): LengthAwarePaginator;

    public function getCategory(string $categoryId): Category;

    public function addCategory(CreateCategoryData $data): Category;

    public function category(Category $category): AdminShopCategoryHttpServiceContract;

    /** @return LengthAwarePaginator<Brand> */
    public function getBrandList(): LengthAwarePaginator;

    public function getBrand(string $brandId): Brand;

    public function addBrand(CreateBrandData $data): Brand;

    public function brand(Brand $brand): AdminShopBrandHttpServiceContract;

    /** @return LengthAwarePaginator<Product> */
    public function getProductList(): LengthAwarePaginator;

    public function getProduct(string $productId): Product;

    public function addProduct(CreateProductData $data): Product;

    public function product(Product $product): AdminShopProductHttpServiceContract;

    /** @return LengthAwarePaginator<Coupon> */
    public function getCouponList(): LengthAwarePaginator;

    public function getCoupon(string $couponId): Coupon;

    public function addCoupon(CreateCouponData $data): Coupon;

    public function coupon(Coupon $coupon): AdminShopCouponHttpServiceContract;

    /** @return LengthAwarePaginator<Discount> */
    public function getDiscountList(): LengthAwarePaginator;

    public function getDiscount(string $discountId): Discount;

    public function addDiscount(CreateDiscountData $data): Discount;

    public function discount(Discount $discount): AdminShopDiscountHttpServiceContract;
}
