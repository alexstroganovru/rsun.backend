<?php

declare(strict_types=1);

namespace Project\Default\Module\Services;

use Illuminate\Database\Eloquent\Collection;
use Project\Default\Module\Data\Basket\Coupon\ApplyProjectBasketCouponData;
use Project\Default\Module\Data\Basket\Coupon\CancelProjectBasketCouponData;
use Project\Default\Module\Data\Basket\Product\AddProjectBasketProductData;
use Project\Default\Module\Data\Basket\Product\DeleteProjectBasketProductData;
use Project\Default\Module\Data\Basket\Product\DeleteProjectBasketProductListData;
use Project\Default\Module\Entities\Project;
use Project\Default\Module\Repositories\Contracts\ProjectRepositoryContract;
use Project\Default\Module\Services\Contracts\ProjectBasketServiceContract;
use Project\Product\Module\Dictionaries\ProjectProductDictionary;
use Project\Product\Module\Entities\ProjectProduct;
use Project\Product\Module\Enums\ProjectProductStatusEnum;
use Shop\Basket\Module\Data\BasketCoupon\ApplyBasketCouponData;
use Shop\Basket\Module\Data\BasketCoupon\CancelBasketCouponData;
use Shop\Basket\Module\Data\BasketProduct\AddBasketProductData;
use Shop\Basket\Module\Data\BasketProduct\DeleteBasketProductData;
use Shop\Basket\Module\Data\BasketProduct\DeleteBasketProductListData;
use Shop\Basket\Module\Dictionaries\BasketProductDictionary;
use Shop\Basket\Module\Entities\Basket;
use Shop\Basket\Module\Entities\BasketProduct;
use Shop\Basket\Module\Exceptions\Rule\BasketProduct\BasketProductMinimalNotMultipleQuantity;
use Shop\Basket\Module\Exceptions\Rule\BasketProduct\BasketProductOutStock;
use Shop\Basket\Module\Services\BasketManager;
use Shop\Basket\Module\Services\Contracts\BasketServiceContract;
use Shop\Product\Module\Dictionaries\ProductDictionary;

class ProjectBasketService extends AbstractService implements ProjectBasketServiceContract
{
    private BasketServiceContract $service;

    public function __construct(
        private readonly Project $project,
        Basket $basket,

        private readonly ProjectRepositoryContract $repository
    ) {
        $this->service = BasketManager::service($basket);
    }

    public function get(): Basket
    {
        return $this->handleDiscountList($this->handleCouponList($this->handleProductList($this->service->get())));
    }

    public function clear(): self
    {
        $this->service->clear();

        return $this;
    }

    /** @return Collection<ProjectProduct> */
    public function getExtendedProductList(): Collection
    {
        $productIdList = $this->service->getProductList()
            ->map(static fn (BasketProduct $basketProduct): ?string => $basketProduct->getProductId())
            ->filter()
            ->toArray();

        return $this->repository->basket()
            ->getProjectProductListWithChildrenByProductIdList($this->project, $productIdList);
    }

    public function addProduct(AddProjectBasketProductData $data): self
    {
        $projectProduct = $this->repository->product()->findById($this->project, $data->productId);

        $minimal = $projectProduct->minimal ?? $projectProduct->product->minimal;
        $quantity = $data->quantity ?? $minimal;

        ProjectProductStatusEnum::checkDisableAddInBasket($projectProduct->{ProjectProductDictionary::FIELD_STATUS}) &&
        throw new BasketProductOutStock();

        ($quantity % $minimal !== 0) && throw new BasketProductMinimalNotMultipleQuantity();

        $this->service->addProduct(AddBasketProductData::from([
            'productId' => $projectProduct->getProductId(),
            BasketProductDictionary::FIELD_QUANTITY => $quantity,

            BasketProductDictionary::FIELD_TITLE => $projectProduct->title ?? $projectProduct->product->title,
            BasketProductDictionary::FIELD_ANNOTATION => $projectProduct->annotation ?? $projectProduct->product->annotation,

            BasketProductDictionary::FIELD_PRICE => $projectProduct->price ?? $projectProduct->product->price,
            BasketProductDictionary::FIELD_CURRENCY => $projectProduct->currency ?? $projectProduct->product->currency,
        ]));

        $this->autoApplyDiscount();

        return $this;
    }

    public function deleteProduct(DeleteProjectBasketProductData $data): self
    {
        $projectProduct = $this->repository->product()->findById($this->project, $data->productId);

        $this->service->deleteProduct(DeleteBasketProductData::from(['productId' => $projectProduct->getProductId()]));

        $this->autoApplyDiscount();

        return $this;
    }

    public function deleteProductList(DeleteProjectBasketProductListData $data): self
    {
        $projectProductList = $this->repository->product()->getListById($this->project, $data->productIdList);

        $productIdList = $projectProductList
            ->map(static fn (ProjectProduct $projectProduct): ?string => $projectProduct->getProductId())
            ->filter()
            ->toArray();

        $this->service->deleteProductList(DeleteBasketProductListData::from(['productIdList' => $productIdList]));

        return $this;
    }

    public function applyCoupon(ApplyProjectBasketCouponData $data): self
    {
        // TODO: проверить есть ли code для проекта

        $this->service->applyCoupon(ApplyBasketCouponData::from([]));

        return $this;
    }

    public function cancelCoupon(CancelProjectBasketCouponData $data): self
    {
        // TODO: проверить есть ли купон для проекта

        $this->service->cancelCoupon(CancelBasketCouponData::from(['couponId' => $data->couponId]));

        return $this;
    }

    private function autoApplyDiscount(): void
    {
        // TODO: проверить есть ли скидка для корзины в проекте и автоматически применить ее
    }

    private function handleProductList(Basket $basket): Basket
    {
        $productIdList = $basket->productList
            ->map(static fn (BasketProduct $basketProduct): ?string => $basketProduct->getProductId())
            ->filter()
            ->toArray();

        $projectProductIdList = $this->repository->basket()
            ->getProjectProductIdListByProductIdList($this->project, $productIdList);

        $basket->productList->map(static function (BasketProduct $basketProduct) use ($projectProductIdList) {
            $projectProductId = $projectProductIdList[$basketProduct->getProductId()] ?? null;

            $basketProduct->setAttribute(ProductDictionary::FIELD_RELATION_ID, $projectProductId);

            return $basketProduct;
        });

        return $basket;
    }

    private function handleCouponList(Basket $basket): Basket
    {
        return $basket; // TODO: добавить логику обработки купонов если требуется
    }

    private function handleDiscountList(Basket $basket): Basket
    {
        return $basket; // TODO: добавить логику обработки скидок если требуется
    }
}
