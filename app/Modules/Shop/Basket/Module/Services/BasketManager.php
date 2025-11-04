<?php

declare(strict_types=1);

namespace Shop\Basket\Module\Services;

use Shop\Basket\Module\Actions\CreateBasketAction;
use Shop\Basket\Module\Data\Basket\CreateBasketData;
use Shop\Basket\Module\Entities\Basket;
use Shop\Basket\Module\Repositories\BasketCouponRepository;
use Shop\Basket\Module\Repositories\BasketDiscountRepository;
use Shop\Basket\Module\Repositories\BasketProductRepository;
use Shop\Basket\Module\Repositories\BasketRepository;
use Shop\Basket\Module\Repositories\Contracts\BasketRepositoryContract;
use Shop\Basket\Module\Services\Contracts\BasketServiceContract;
use Shop\Coupon\Module\Services\CouponManager;
use Shop\Discount\Module\Services\DiscountManager;
use Shop\Product\Module\Services\ProductManager;

final class BasketManager
{
    public static function byNew(CreateBasketData $data): BasketServiceContract
    {
        return self::service((new CreateBasketAction($data))->handle());
    }

    // ---

    public static function service(Basket $basket): BasketServiceContract
    {
        return self::factory()
            ->withModel($basket)
            ->make();
    }

    public static function repository(): BasketRepositoryContract
    {
        return new BasketRepository(
            product: new BasketProductRepository(
                realProduct: ProductManager::repository()
            ),
            coupon: new BasketCouponRepository(
                realCoupon: CouponManager::repository()
            ),
            discount: new BasketDiscountRepository(
                realDiscount: DiscountManager::repository()
            ),
        );
        // return app()->make(BasketRepositoryContract::class); // FIXME: NOT IDEAS WHY NOT WORKING
    }

    // ---

    private static function factory(): BasketServiceFactory
    {
        return new BasketServiceFactory();
    }
}
