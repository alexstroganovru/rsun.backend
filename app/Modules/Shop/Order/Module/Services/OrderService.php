<?php

declare(strict_types=1);

namespace Shop\Order\Module\Services;

use Illuminate\Database\Eloquent\Collection;
use Payment\Invoice\Module\Entities\Invoice;
use Shop\Order\Module\Actions\Contact\CreateOrderContactAction;
use Shop\Order\Module\Actions\Contact\UpdateOrderContactAction;
use Shop\Order\Module\Actions\Coupon\ApplyOrderCouponAction;
use Shop\Order\Module\Actions\Coupon\CancelOrderCouponAction;
use Shop\Order\Module\Actions\Coupon\ClearOrderCouponListAction;
use Shop\Order\Module\Actions\Coupon\SyncOrderCouponListAction;
use Shop\Order\Module\Actions\Discount\ApplyOrderDiscountAction;
use Shop\Order\Module\Actions\Discount\CancelOrderDiscountAction;
use Shop\Order\Module\Actions\Discount\ClearOrderDiscountListAction;
use Shop\Order\Module\Actions\Discount\SyncOrderDiscountListAction;
use Shop\Order\Module\Actions\Invoice\CancelOrderInvoiceAction;
use Shop\Order\Module\Actions\Invoice\ClearOrderInvoiceListAction;
use Shop\Order\Module\Actions\Invoice\CreateOrderInvoiceAction;
use Shop\Order\Module\Actions\Invoice\SyncOrderInvoiceListAction;
use Shop\Order\Module\Actions\Invoice\UpdateOrderInvoiceAction;
use Shop\Order\Module\Actions\Product\AddOrderBlankProductAction;
use Shop\Order\Module\Actions\Product\AddOrderProductAction;
use Shop\Order\Module\Actions\Product\AttachOrderProductAction;
use Shop\Order\Module\Actions\Product\ClearOrderProductListAction;
use Shop\Order\Module\Actions\Product\DeleteOrderBlankProductAction;
use Shop\Order\Module\Actions\Product\DeleteOrderProductAction;
use Shop\Order\Module\Actions\Product\DeleteOrderProductListAction;
use Shop\Order\Module\Actions\Product\SyncOrderProductListAction;
use Shop\Order\Module\Data\Order\Contact\CreateOrderContactData;
use Shop\Order\Module\Data\Order\Contact\UpdateOrderContactData;
use Shop\Order\Module\Data\Order\Invoice\CancelOrderInvoiceData;
use Shop\Order\Module\Data\Order\Invoice\CreateOrderInvoiceData;
use Shop\Order\Module\Data\Order\Invoice\UpdateOrderInvoiceData;
use Shop\Order\Module\Data\OrderCoupon\ApplyOrderCouponData;
use Shop\Order\Module\Data\OrderCoupon\CancelOrderCouponData;
use Shop\Order\Module\Data\OrderDiscount\ApplyOrderDiscountData;
use Shop\Order\Module\Data\OrderDiscount\CancelOrderDiscountData;
use Shop\Order\Module\Data\OrderProduct\AddOrderProductData;
use Shop\Order\Module\Data\OrderProduct\AttachOrderProductData;
use Shop\Order\Module\Data\OrderProduct\CreateOrderProductData;
use Shop\Order\Module\Data\OrderProduct\DeleteOrderBlankProductData;
use Shop\Order\Module\Data\OrderProduct\DeleteOrderProductData;
use Shop\Order\Module\Data\OrderProduct\DeleteOrderProductListData;
use Shop\Order\Module\Entities\Order;
use Shop\Order\Module\Entities\OrderContact;
use Shop\Order\Module\Entities\OrderCoupon;
use Shop\Order\Module\Entities\OrderDiscount;
use Shop\Order\Module\Entities\OrderProduct;
use Shop\Order\Module\Exceptions\Rule\OrderContact\OrderContactDisableChange;
use Shop\Order\Module\Exceptions\Rule\OrderInvoice\OrderInvoiceDisableChange;
use Shop\Order\Module\Exceptions\Rule\OrderProduct\OrderProductDisableChange;
use Shop\Order\Module\Repositories\Contracts\OrderRepositoryContract;
use Shop\Order\Module\Services\Contracts\OrderServiceContract;

final class OrderService extends AbstractService implements OrderServiceContract
{
    private Order $order;

    public function __construct(
        Order $order,
        private readonly OrderRepositoryContract $repository,
    ) {
        $this->set($order);
    }

    public function get(): Order
    {
        return $this->order;
    }

    public function set(Order $order): self
    {
        $this->order = $this->repository->load($order);

        return $this;
    }

    public function refresh(): self
    {
        $this->order = $this->repository->fresh($this->order);

        try {
            $this->synchronization();
        } catch (
            OrderContactDisableChange|
            OrderProductDisableChange|
            OrderContactDisableChange|
            OrderProductDisableChange|
            OrderInvoiceDisableChange
        ) {
            // ---
        }

        return $this;
    }

    public function getContact(): ?OrderContact
    {
        return $this->order?->contact;
    }

    public function createContact(CreateOrderContactData $data): self
    {
        (new CreateOrderContactAction($this->order, $data))->handle();

        $this->updateContactRelationship();

        return $this;
    }

    public function updateContact(UpdateOrderContactData $data): self
    {
        (new UpdateOrderContactAction($this->order, $data))->handle();

        $this->updateContactRelationship();

        return $this;
    }

    /** @return Collection<OrderProduct> */
    public function getProductList(): Collection
    {
        return $this->order->productList;
    }

    public function addProduct(AddOrderProductData $data): self
    {
        (new AddOrderProductAction($this->order, $data))->handle();

        $this->updateProductRelationship();
        $this->synchronization();

        return $this;
    }

    public function attachProduct(AttachOrderProductData $data): self
    {
        (new AttachOrderProductAction($this->order, $data))->handle();

        $this->updateProductRelationship();
        $this->synchronization();

        return $this;
    }

    public function deleteProduct(DeleteOrderProductData $data): self
    {
        (new DeleteOrderProductAction($this->order, $data))->handle();

        $this->updateProductRelationship();
        $this->synchronization();

        return $this;
    }

    public function deleteProductList(DeleteOrderProductListData $data): self
    {
        (new DeleteOrderProductListAction($this->order, $data))->handle();

        $this->updateProductRelationship();
        $this->synchronization();

        return $this;
    }

    public function addBlankProduct(CreateOrderProductData $data): self
    {
        (new AddOrderBlankProductAction($this->order, $data))->handle();

        $this->updateProductRelationship();
        $this->synchronization();

        return $this;
    }

    public function deleteBlankProduct(DeleteOrderBlankProductData $data): self
    {
        (new DeleteOrderBlankProductAction($this->order, $data))->handle();

        $this->updateProductRelationship();
        $this->synchronization();

        return $this;
    }

    public function clearProductList(): self
    {
        (new ClearOrderProductListAction($this->order))->handle();

        $this->updateProductRelationship();
        $this->synchronization();

        return $this;
    }

    /** @return Collection<OrderCoupon> */
    public function getCouponList(): Collection
    {
        return $this->order->couponList;
    }

    public function applyCoupon(ApplyOrderCouponData $data): self
    {
        (new ApplyOrderCouponAction($this->order, $data))->handle();

        $this->updateCouponRelationship();
        $this->synchronization();

        return $this;
    }

    public function cancelCoupon(CancelOrderCouponData $data): self
    {
        (new CancelOrderCouponAction($this->order, $data))->handle();

        $this->updateCouponRelationship();
        $this->synchronization();

        return $this;
    }

    public function clearCouponList(): self
    {
        (new ClearOrderCouponListAction($this->order))->handle();

        $this->updateCouponRelationship();
        $this->synchronization();

        return $this;
    }

    /** @return Collection<OrderDiscount> */
    public function getDiscountList(): Collection
    {
        return $this->order->discountList;
    }

    public function applyDiscount(ApplyOrderDiscountData $data): self
    {
        (new ApplyOrderDiscountAction($this->order, $data))->handle();

        $this->updateDiscountRelationship();
        $this->synchronization();

        return $this;
    }

    public function cancelDiscount(CancelOrderDiscountData $data): self
    {
        (new CancelOrderDiscountAction($this->order, $data))->handle();

        $this->updateDiscountRelationship();
        $this->synchronization();

        return $this;
    }

    public function clearDiscountList(): self
    {
        (new ClearOrderDiscountListAction($this->order))->handle();

        $this->updateDiscountRelationship();
        $this->synchronization();

        return $this;
    }

    /** @return Collection<Invoice> */
    public function getInvoiceList(): Collection
    {
        return $this->order->invoiceList;
    }

    public function createInvoice(CreateOrderInvoiceData $data): self
    {
        (new CreateOrderInvoiceAction($this->order, $data))->handle();

        $this->updateInvoiceRelationship();
        $this->synchronization();

        return $this;
    }

    public function updateInvoice(UpdateOrderInvoiceData $data): self
    {
        (new UpdateOrderInvoiceAction($this->order, $data))->handle();

        $this->updateInvoiceRelationship();
        $this->synchronization();

        return $this;
    }

    public function cancelInvoice(CancelOrderInvoiceData $data): self
    {
        (new CancelOrderInvoiceAction($this->order, $data))->handle();

        $this->updateInvoiceRelationship();
        $this->synchronization();

        return $this;
    }

    public function clearInvoiceList(): self
    {
        (new ClearOrderInvoiceListAction($this->order))->handle();

        $this->updateInvoiceRelationship();

        return $this;
    }

    private function synchronization(): void
    {
        if ((new SyncOrderProductListAction($this->order))->handle()) {
            $this->updateProductRelationship();
        }

        if ((new SyncOrderCouponListAction($this->order))->handle()) {
            $this->updateCouponRelationship();
        }

        if ((new SyncOrderDiscountListAction($this->order))->handle()) {
            $this->updateDiscountRelationship();
        }

        if ((new SyncOrderInvoiceListAction($this->order))->handle()) {
            $this->updateInvoiceRelationship();
        }
    }

    private function updateContactRelationship(): void
    {
        $this->set($this->repository->contact()->load($this->order));
    }

    private function updateProductRelationship(): void
    {
        $this->set($this->repository->product()->load($this->order));
    }

    private function updateDiscountRelationship(): void
    {
        $this->set($this->repository->discount()->load($this->order));
    }

    private function updateCouponRelationship(): void
    {
        $this->set($this->repository->coupon()->load($this->order));
    }

    private function updateInvoiceRelationship(): void
    {
        $this->set($this->repository->invoice()->load($this->order));
    }
}
