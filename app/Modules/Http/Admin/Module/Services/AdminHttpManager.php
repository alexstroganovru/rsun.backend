<?php

declare(strict_types=1);

namespace Http\Admin\Module\Services;

use Http\Admin\Module\Repositories\AdminHttpRepository;
use Http\Admin\Module\Repositories\Contracts\AdminHttpRepositoryContract;
use Http\Admin\Module\Repositories\Crm\AdminCrmHttpRepository;
use Http\Admin\Module\Repositories\Payment\AdminPaymentHttpRepository;
use Http\Admin\Module\Repositories\Project\AdminProjectHttpRepository;
use Http\Admin\Module\Repositories\Setting\AdminSettingHttpRepository;
use Http\Admin\Module\Repositories\Shop\AdminShopBrandHttpRepository;
use Http\Admin\Module\Repositories\Shop\AdminShopCategoryHttpRepository;
use Http\Admin\Module\Repositories\Shop\AdminShopCouponHttpRepository;
use Http\Admin\Module\Repositories\Shop\AdminShopDiscountHttpRepository;
use Http\Admin\Module\Repositories\Shop\AdminShopHttpRepository;
use Http\Admin\Module\Repositories\Shop\AdminShopProductHttpRepository;
use Http\Admin\Module\Repositories\Warehouse\AdminWarehouseHttpRepository;
use Http\Admin\Module\Services\Contracts\AdminHttpServiceContract;

final class AdminHttpManager
{
    public static function service(): AdminHttpServiceContract
    {
        return self::factory()->make();
    }

    public static function repository(): AdminHttpRepositoryContract
    {
        return new AdminHttpRepository(
            crm: new AdminCrmHttpRepository(),

            project: new AdminProjectHttpRepository(),

            shop: new AdminShopHttpRepository(
                category: new AdminShopCategoryHttpRepository(),
                brand: new AdminShopBrandHttpRepository(),
                product: new AdminShopProductHttpRepository(),
                coupon: new AdminShopCouponHttpRepository(),
                discount: new AdminShopDiscountHttpRepository(),
            ),

            payment: new AdminPaymentHttpRepository(),

            warehouse: new AdminWarehouseHttpRepository(),

            setting: new AdminSettingHttpRepository(),
        );
        // return app()->make(AdminHttpRepositoryContract::class); // FIXME: NOT IDEAS WHY NOT WORKING
    }

    // ---

    private static function factory(): AdminHttpServiceFactory
    {
        return new AdminHttpServiceFactory();
    }
}
