<?php

declare(strict_types=1);

namespace Http\Admin\Module\Services\Shop;

use Http\Admin\Module\Repositories\Contracts\Shop\AdminShopHttpRepositoryContract;
use Http\Admin\Module\Services\AbstractService;
use Http\Admin\Module\Services\Contracts\Shop\AdminShopBrandHttpServiceContract;
use Http\Admin\Module\Services\Contracts\Shop\AdminShopCategoryHttpServiceContract;
use Http\Admin\Module\Services\Contracts\Shop\AdminShopCouponHttpServiceContract;
use Http\Admin\Module\Services\Contracts\Shop\AdminShopDiscountHttpServiceContract;
use Http\Admin\Module\Services\Contracts\Shop\AdminShopHttpServiceContract;
use Http\Admin\Module\Services\Contracts\Shop\AdminShopProductHttpServiceContract;
use Illuminate\Pagination\LengthAwarePaginator;
use Shop\Brand\Module\Data\Brand\CreateBrandData;
use Shop\Brand\Module\Entities\Brand;
use Shop\Brand\Module\Services\BrandManager;
use Shop\Category\Module\Data\Category\CreateCategoryData;
use Shop\Category\Module\Entities\Category;
use Shop\Category\Module\Services\CategoryManager;
use Shop\Coupon\Module\Data\Coupon\CreateCouponData;
use Shop\Coupon\Module\Entities\Coupon;
use Shop\Coupon\Module\Services\CouponManager;
use Shop\Discount\Module\Data\Discount\CreateDiscountData;
use Shop\Discount\Module\Entities\Discount;
use Shop\Discount\Module\Services\DiscountManager;
use Shop\Product\Module\Data\Product\CreateProductData;
use Shop\Product\Module\Entities\Product;
use Shop\Product\Module\Services\ProductManager;

class AdminShopHttpService extends AbstractService implements AdminShopHttpServiceContract
{
    public function __construct(
        private readonly AdminShopHttpRepositoryContract $repository,
    ) {}

    /** @return LengthAwarePaginator<Category> */
    public function getCategoryList(): LengthAwarePaginator
    {
        return $this->repository->category()->getListWithPagination();
    }

    public function getCategory(int|string $categoryId): Category
    {
        return $this->repository->category()->findById($categoryId);
    }

    public function addCategory(CreateCategoryData $data): Category
    {
        return CategoryManager::byNew($data)->get();
    }

    public function category(Category $category): AdminShopCategoryHttpServiceContract
    {
        return new AdminShopCategoryHttpService($category, $this->repository->category());
    }

    /** @return LengthAwarePaginator<Brand> */
    public function getBrandList(): LengthAwarePaginator
    {
        return $this->repository->brand()->getListWithPagination();
    }

    public function getBrand(int|string $brandId): Brand
    {
        return $this->repository->brand()->findById($brandId);
    }

    public function addBrand(CreateBrandData $data): Brand
    {
        return BrandManager::byNew($data)->get();
    }

    public function brand(Brand $brand): AdminShopBrandHttpServiceContract
    {
        return new AdminShopBrandHttpService($brand, $this->repository->brand());
    }

    /** @return LengthAwarePaginator<Product> */
    public function getProductList(): LengthAwarePaginator
    {
        return $this->repository->product()->getListWithPagination();
    }

    public function getProduct(int|string $productId): Product
    {
        return $this->repository->product()->findById($productId);
    }

    public function addProduct(CreateProductData $data): Product
    {
        return ProductManager::byNew($data)->get();
    }

    public function product(Product $product): AdminShopProductHttpServiceContract
    {
        return new AdminShopProductHttpService($product, $this->repository->product());
    }

    /** @return LengthAwarePaginator<Coupon> */
    public function getCouponList(): LengthAwarePaginator
    {
        return $this->repository->coupon()->getListWithPagination();
    }

    public function getCoupon(string $couponId): Coupon
    {
        return $this->repository->coupon()->findById($couponId);
    }

    public function addCoupon(CreateCouponData $data): Coupon
    {
        return CouponManager::byNew($data)->get();
    }

    public function coupon(Coupon $coupon): AdminShopCouponHttpServiceContract
    {
        return new AdminShopCouponHttpService($coupon, $this->repository->coupon());
    }

    /** @return LengthAwarePaginator<Discount> */
    public function getDiscountList(): LengthAwarePaginator
    {
        return $this->repository->discount()->getListWithPagination();
    }

    public function getDiscount(int|string $discountId): Discount
    {
        return $this->repository->discount()->findById($discountId);
    }

    public function addDiscount(CreateDiscountData $data): Discount
    {
        return DiscountManager::byNew($data)->get();
    }

    public function discount(Discount $discount): AdminShopDiscountHttpServiceContract
    {
        return new AdminShopDiscountHttpService($discount, $this->repository->discount());
    }
}
