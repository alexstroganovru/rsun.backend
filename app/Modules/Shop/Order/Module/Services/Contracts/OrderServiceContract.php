<?php

declare(strict_types=1);

namespace Shop\Order\Module\Services\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Payment\Invoice\Module\Entities\Invoice;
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

interface OrderServiceContract
{
    public function get(): Order;

    public function set(Order $order): self;

    public function refresh(): self;

    public function getContact(): ?OrderContact;

    public function createContact(CreateOrderContactData $data): self;

    public function updateContact(UpdateOrderContactData $data): self;

    /** @return Collection<OrderProduct> */
    public function getProductList(): Collection;

    public function addProduct(AddOrderProductData $data): self;

    public function attachProduct(AttachOrderProductData $data): self;

    public function deleteProduct(DeleteOrderProductData $data): self;

    public function deleteProductList(DeleteOrderProductListData $data): self;

    public function addBlankProduct(CreateOrderProductData $data): self;

    public function deleteBlankProduct(DeleteOrderBlankProductData $data): self;

    public function clearProductList(): self;

    /**  @return Collection<OrderCoupon> */
    public function getCouponList(): Collection;

    public function applyCoupon(ApplyOrderCouponData $data): self;

    public function cancelCoupon(CancelOrderCouponData $data): self;

    public function clearCouponList(): self;

    /** @return Collection<OrderDiscount> */
    public function getDiscountList(): Collection;

    public function applyDiscount(ApplyOrderDiscountData $data): self;

    public function cancelDiscount(CancelOrderDiscountData $data): self;

    public function clearDiscountList(): self;

    /** @return Collection<Invoice> */
    public function getInvoiceList(): Collection;

    public function createInvoice(CreateOrderInvoiceData $data): self;

    public function updateInvoice(UpdateOrderInvoiceData $data): self;

    public function cancelInvoice(CancelOrderInvoiceData $data): self;

    public function clearInvoiceList(): self;
}
