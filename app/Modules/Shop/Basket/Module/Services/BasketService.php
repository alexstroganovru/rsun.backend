<?php

declare(strict_types=1);

namespace Shop\Basket\Module\Services;

use Illuminate\Database\Eloquent\Collection;
use Shop\Basket\Module\Actions\Coupon\ApplyBasketCouponAction;
use Shop\Basket\Module\Actions\Coupon\CancelBasketCouponAction;
use Shop\Basket\Module\Actions\Coupon\ClearBasketCouponListAction;
use Shop\Basket\Module\Actions\Coupon\SyncBasketCouponListAction;
use Shop\Basket\Module\Actions\Discount\ApplyBasketDiscountAction;
use Shop\Basket\Module\Actions\Discount\CancelBasketDiscountAction;
use Shop\Basket\Module\Actions\Discount\ClearBasketDiscountListAction;
use Shop\Basket\Module\Actions\Discount\SyncBasketDiscountListAction;
use Shop\Basket\Module\Actions\Product\AddBasketBlankProductAction;
use Shop\Basket\Module\Actions\Product\AddBasketProductAction;
use Shop\Basket\Module\Actions\Product\AttachBasketProductAction;
use Shop\Basket\Module\Actions\Product\ClearBasketProductListAction;
use Shop\Basket\Module\Actions\Product\DeleteBasketBlankProductAction;
use Shop\Basket\Module\Actions\Product\DeleteBasketProductAction;
use Shop\Basket\Module\Actions\Product\DeleteBasketProductListAction;
use Shop\Basket\Module\Actions\Product\SyncBasketProductListAction;
use Shop\Basket\Module\Data\Basket\CreateBasketData;
use Shop\Basket\Module\Data\BasketCoupon\ApplyBasketCouponData;
use Shop\Basket\Module\Data\BasketCoupon\CancelBasketCouponData;
use Shop\Basket\Module\Data\BasketDiscount\ApplyBasketDiscountData;
use Shop\Basket\Module\Data\BasketDiscount\CancelBasketDiscountData;
use Shop\Basket\Module\Data\BasketProduct\AddBasketProductData;
use Shop\Basket\Module\Data\BasketProduct\AttachBasketProductData;
use Shop\Basket\Module\Data\BasketProduct\CreateBasketProductData;
use Shop\Basket\Module\Data\BasketProduct\DeleteBasketBlankProductData;
use Shop\Basket\Module\Data\BasketProduct\DeleteBasketProductData;
use Shop\Basket\Module\Data\BasketProduct\DeleteBasketProductListData;
use Shop\Basket\Module\Entities\Basket;
use Shop\Basket\Module\Entities\BasketCoupon;
use Shop\Basket\Module\Entities\BasketDiscount;
use Shop\Basket\Module\Entities\BasketProduct;
use Shop\Basket\Module\Exceptions\Rule\Basket\BasketDisableChange;
use Shop\Basket\Module\Repositories\Contracts\BasketRepositoryContract;
use Shop\Basket\Module\Services\Contracts\BasketServiceContract;

final class BasketService extends AbstractService implements BasketServiceContract
{
    private Basket $basket;

    public function __construct(
        Basket $basket,
        private readonly BasketRepositoryContract $repository,
    ) {
        $this->set($basket);
    }

    public function get(): Basket
    {
        return $this->basket;
    }

    public function set(Basket $basket): self
    {
        $this->basket = $this->repository->load($basket);

        return $this;
    }

    public function refresh(): self
    {
        $this->basket = $this->repository->fresh($this->basket);

        try {
            $this->synchronization();
        } catch (BasketDisableChange) {
            // ---
        }

        return $this;
    }

    public function clear(): self
    {
        return $this->set(
            BasketManager::byNew(CreateBasketData::from(['sessionId' => $this->basket->session_id]))->get()
        );
    }

    /** @return Collection<BasketProduct> */
    public function getProductList(): Collection
    {
        return $this->basket->productList;
    }

    public function addProduct(AddBasketProductData $data): self
    {
        (new AddBasketProductAction($this->basket, $data))->handle();

        $this->updateProductRelationship();
        $this->synchronization();

        return $this;
    }

    public function attachProduct(AttachBasketProductData $data): self
    {
        (new AttachBasketProductAction($this->basket, $data))->handle();

        $this->updateProductRelationship();
        $this->synchronization();

        return $this;
    }

    public function deleteProduct(DeleteBasketProductData $data): self
    {
        (new DeleteBasketProductAction($this->basket, $data))->handle();

        $this->updateProductRelationship();
        $this->synchronization();

        return $this;
    }

    public function deleteProductList(DeleteBasketProductListData $data): self
    {
        (new DeleteBasketProductListAction($this->basket, $data))->handle();

        $this->updateProductRelationship();
        $this->synchronization();

        return $this;
    }

    public function addBlankProduct(CreateBasketProductData $data): self
    {
        (new AddBasketBlankProductAction($this->basket, $data))->handle();

        $this->updateProductRelationship();
        $this->synchronization();

        return $this;
    }

    public function deleteBlankProduct(DeleteBasketBlankProductData $data): self
    {
        (new DeleteBasketBlankProductAction($this->basket, $data))->handle();

        $this->updateProductRelationship();
        $this->synchronization();

        return $this;
    }

    public function clearProductList(): self
    {
        (new ClearBasketProductListAction($this->basket))->handle();

        $this->updateProductRelationship();
        $this->synchronization();

        return $this;
    }

    /** @return Collection<BasketCoupon> */
    public function getCouponList(): Collection
    {
        return $this->basket->couponList;
    }

    public function applyCoupon(ApplyBasketCouponData $data): self
    {
        (new ApplyBasketCouponAction($this->basket, $data))->handle();

        $this->updateCouponRelationship();
        $this->synchronization();

        return $this;
    }

    public function cancelCoupon(CancelBasketCouponData $data): self
    {
        (new CancelBasketCouponAction($this->basket, $data))->handle();

        $this->updateCouponRelationship();
        $this->synchronization();

        return $this;
    }

    public function clearCouponList(): self
    {
        (new ClearBasketCouponListAction($this->basket))->handle();

        $this->updateCouponRelationship();

        return $this;
    }

    /** @return Collection<BasketDiscount> */
    public function getDiscountList(): Collection
    {
        return $this->basket->discountList;
    }

    public function applyDiscount(ApplyBasketDiscountData $data): self
    {
        (new ApplyBasketDiscountAction($this->basket, $data))->handle();

        $this->updateDiscountRelationship();
        $this->synchronization();

        return $this;
    }

    public function cancelDiscount(CancelBasketDiscountData $data): self
    {
        (new CancelBasketDiscountAction($this->basket, $data))->handle();

        $this->updateDiscountRelationship();
        $this->synchronization();

        return $this;
    }

    public function clearDiscountList(): self
    {
        (new ClearBasketDiscountListAction($this->basket))->handle();

        $this->updateDiscountRelationship();

        return $this;
    }

    private function synchronization(): void
    {
        if ((new SyncBasketProductListAction($this->basket))->handle()) {
            $this->updateProductRelationship();
        }

        if ((new SyncBasketCouponListAction($this->basket))->handle()) {
            $this->updateCouponRelationship();
        }

        if ((new SyncBasketDiscountListAction($this->basket))->handle()) {
            $this->updateDiscountRelationship();
        }
    }

    private function updateProductRelationship(): void
    {
        $this->set($this->repository->product()->load($this->basket));
    }

    private function updateDiscountRelationship(): void
    {
        $this->set($this->repository->discount()->load($this->basket));
    }

    private function updateCouponRelationship(): void
    {
        $this->set($this->repository->coupon()->load($this->basket));
    }
}
