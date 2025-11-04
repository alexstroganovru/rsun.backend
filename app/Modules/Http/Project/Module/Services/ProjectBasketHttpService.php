<?php

declare(strict_types=1);

namespace Http\Project\Module\Services;

use Http\Project\Module\Http\Responses\Basket\BasketResponse;
use Http\Project\Module\Http\Responses\Basket\Product\Extended\BasketExtendedProductListResponse;
use Http\Project\Module\Services\Contracts\ProjectBasketHttpServiceContract;
use Project\Default\Module\Data\Basket\Coupon\ApplyProjectBasketCouponData;
use Project\Default\Module\Data\Basket\Coupon\CancelProjectBasketCouponData;
use Project\Default\Module\Data\Basket\Product\AddProjectBasketProductData;
use Project\Default\Module\Data\Basket\Product\DeleteProjectBasketProductData;
use Project\Default\Module\Data\Basket\Product\DeleteProjectBasketProductListData;
use Project\Default\Module\Entities\Project;
use Project\Default\Module\Services\Contracts\ProjectBasketServiceContract;
use Shop\Basket\Module\Entities\Basket;

class ProjectBasketHttpService extends AbstractService implements ProjectBasketHttpServiceContract
{
    public function __construct(
        private readonly Project $project,
        private readonly ProjectBasketServiceContract $service,
    ) {}

    public function get(): Basket
    {
        return $this->service->get();
    }

    public function clear(): void
    {
        $this->service->clear();
    }

    public function getData(): BasketResponse
    {
        return BasketResponse::fromEntity($this->get());
    }

    public function getExtendedProductList(): BasketExtendedProductListResponse
    {
        return BasketExtendedProductListResponse::fromCollection($this->service->getExtendedProductList());
    }

    public function addProduct(AddProjectBasketProductData $data): void
    {
        $this->service->addProduct($data);
    }

    public function deleteProduct(DeleteProjectBasketProductData $data): void
    {
        $this->service->deleteProduct($data);
    }

    public function deleteProductList(DeleteProjectBasketProductListData $data): void
    {
        $this->service->deleteProductList($data);
    }

    public function applyCoupon(ApplyProjectBasketCouponData $data): void
    {
        $this->service->applyCoupon($data);
    }

    public function cancelCoupon(CancelProjectBasketCouponData $data): void
    {
        $this->service->cancelCoupon($data);
    }
}
