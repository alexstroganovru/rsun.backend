<?php

declare(strict_types=1);

namespace Shop\Order\Module\Services;

use Payment\Invoice\Module\Services\InvoiceManager;
use Shop\Basket\Module\Entities\Basket;
use Shop\Coupon\Module\Services\CouponManager;
use Shop\Discount\Module\Services\DiscountManager;
use Shop\Order\Module\Actions\CreateOrderAction;
use Shop\Order\Module\Actions\CreateOrderByBasketAction;
use Shop\Order\Module\Data\Order\CreateOrderByBasketData;
use Shop\Order\Module\Data\Order\CreateOrderData;
use Shop\Order\Module\Entities\Order;
use Shop\Order\Module\Repositories\Contracts\OrderRepositoryContract;
use Shop\Order\Module\Repositories\OrderContactRepository;
use Shop\Order\Module\Repositories\OrderCouponRepository;
use Shop\Order\Module\Repositories\OrderDiscountRepository;
use Shop\Order\Module\Repositories\OrderInvoiceRepository;
use Shop\Order\Module\Repositories\OrderProductRepository;
use Shop\Order\Module\Repositories\OrderRepository;
use Shop\Order\Module\Services\Contracts\OrderServiceContract;
use Shop\Product\Module\Services\ProductManager;

final class OrderManager
{
    public static function byNew(CreateOrderData $data): OrderServiceContract
    {
        return self::service((new CreateOrderAction($data))->handle());
    }

    public static function byBasket(Basket $basket, ?CreateOrderByBasketData $data = null): OrderServiceContract
    {
        return self::service((new CreateOrderByBasketAction($basket, $data))->handle());
    }

    // ---

    public static function service(Order $order): OrderServiceContract
    {
        return self::factory()
            ->withModel($order)
            ->make();
    }

    public static function repository(): OrderRepositoryContract
    {
        return new OrderRepository(
            contact: new OrderContactRepository(),
            product: new OrderProductRepository(
                realProduct: ProductManager::repository()
            ),
            discount: new OrderDiscountRepository(
                realDiscount: DiscountManager::repository()
            ),
            coupon: new OrderCouponRepository(
                realCoupon: CouponManager::repository()
            ),
            invoice: new OrderInvoiceRepository(
                realInvoice: InvoiceManager::repository()
            ),
        );
        // return app()->make(OrderRepositoryContract::class); // FIXME: NOT IDEAS WHY NOT WORKING
    }

    // ---

    private static function factory(): OrderServiceFactory
    {
        return new OrderServiceFactory();
    }
}
