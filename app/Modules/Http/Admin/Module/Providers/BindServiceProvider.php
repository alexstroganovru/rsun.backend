<?php

declare(strict_types=1);

namespace Http\Admin\Module\Providers;

use App\Providers\AbstractBindServiceProvider;
use Http\Admin\Module\Repositories\AdminHttpRepository;
use Http\Admin\Module\Repositories\Contracts\AdminHttpRepositoryContract;
use Http\Admin\Module\Repositories\Contracts\Crm\AdminCrmHttpRepositoryContract;
use Http\Admin\Module\Repositories\Contracts\Payment\AdminPaymentHttpRepositoryContract;
use Http\Admin\Module\Repositories\Contracts\Project\AdminProjectHttpRepositoryContract;
use Http\Admin\Module\Repositories\Contracts\Setting\AdminSettingHttpRepositoryContract;
use Http\Admin\Module\Repositories\Contracts\Shop\AdminShopBrandHttpRepositoryContract;
use Http\Admin\Module\Repositories\Contracts\Shop\AdminShopCategoryHttpRepositoryContract;
use Http\Admin\Module\Repositories\Contracts\Shop\AdminShopCouponHttpRepositoryContract;
use Http\Admin\Module\Repositories\Contracts\Shop\AdminShopDiscountHttpRepositoryContract;
use Http\Admin\Module\Repositories\Contracts\Shop\AdminShopHttpRepositoryContract;
use Http\Admin\Module\Repositories\Contracts\Shop\AdminShopProductHttpRepositoryContract;
use Http\Admin\Module\Repositories\Contracts\Warehouse\AdminWarehouseHttpRepositoryContract;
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
use Http\Admin\Module\Services\AdminHttpService;
use Http\Admin\Module\Services\Contracts\AdminHttpServiceContract;
use Http\Admin\Module\Services\Contracts\Crm\AdminCrmHttpServiceContract;
use Http\Admin\Module\Services\Contracts\Payment\AdminPaymentHttpServiceContract;
use Http\Admin\Module\Services\Contracts\Project\AdminProjectHttpServiceContract;
use Http\Admin\Module\Services\Contracts\Setting\AdminSettingHttpServiceContract;
use Http\Admin\Module\Services\Contracts\Shop\AdminShopBrandHttpServiceContract;
use Http\Admin\Module\Services\Contracts\Shop\AdminShopCategoryHttpServiceContract;
use Http\Admin\Module\Services\Contracts\Shop\AdminShopCouponHttpServiceContract;
use Http\Admin\Module\Services\Contracts\Shop\AdminShopDiscountHttpServiceContract;
use Http\Admin\Module\Services\Contracts\Shop\AdminShopHttpServiceContract;
use Http\Admin\Module\Services\Contracts\Shop\AdminShopProductHttpServiceContract;
use Http\Admin\Module\Services\Contracts\Warehouse\AdminWarehouseHttpServiceContract;
use Http\Admin\Module\Services\Crm\AdminCrmHttpService;
use Http\Admin\Module\Services\Payment\AdminPaymentHttpService;
use Http\Admin\Module\Services\Project\AdminProjectHttpService;
use Http\Admin\Module\Services\Setting\AdminSettingHttpService;
use Http\Admin\Module\Services\Shop\AdminShopBrandHttpService;
use Http\Admin\Module\Services\Shop\AdminShopCategoryHttpService;
use Http\Admin\Module\Services\Shop\AdminShopCouponHttpService;
use Http\Admin\Module\Services\Shop\AdminShopDiscountHttpService;
use Http\Admin\Module\Services\Shop\AdminShopHttpService;
use Http\Admin\Module\Services\Shop\AdminShopProductHttpService;
use Http\Admin\Module\Services\Warehouse\AdminWarehouseHttpService;

final class BindServiceProvider extends AbstractBindServiceProvider
{
    protected function repositories(): void
    {
        $this->app->bind(AdminCrmHttpRepositoryContract::class, AdminCrmHttpRepository::class);

        $this->app->bind(AdminProjectHttpRepositoryContract::class, AdminProjectHttpRepository::class);

        $this->app->bind(AdminShopHttpRepositoryContract::class, AdminShopHttpRepository::class);
        $this->app->bind(AdminShopCategoryHttpRepositoryContract::class, AdminShopCategoryHttpRepository::class);
        $this->app->bind(AdminShopBrandHttpRepositoryContract::class, AdminShopBrandHttpRepository::class);
        $this->app->bind(AdminShopProductHttpRepositoryContract::class, AdminShopProductHttpRepository::class);
        $this->app->bind(AdminShopCouponHttpRepositoryContract::class, AdminShopCouponHttpRepository::class);
        $this->app->bind(AdminShopDiscountHttpRepositoryContract::class, AdminShopDiscountHttpRepository::class);

        $this->app->bind(AdminPaymentHttpRepositoryContract::class, AdminPaymentHttpRepository::class);

        $this->app->bind(AdminWarehouseHttpRepositoryContract::class, AdminWarehouseHttpRepository::class);

        $this->app->bind(AdminSettingHttpRepositoryContract::class, AdminSettingHttpRepository::class);

        $this->app->bind(AdminHttpRepositoryContract::class, AdminHttpRepository::class);
    }

    protected function services(): void
    {
        $this->app->bind(AdminCrmHttpServiceContract::class, AdminCrmHttpService::class);

        $this->app->bind(AdminProjectHttpServiceContract::class, AdminProjectHttpService::class);

        $this->app->bind(AdminShopHttpServiceContract::class, AdminShopHttpService::class);
        $this->app->bind(AdminShopCategoryHttpServiceContract::class, AdminShopCategoryHttpService::class);
        $this->app->bind(AdminShopBrandHttpServiceContract::class, AdminShopBrandHttpService::class);
        $this->app->bind(AdminShopProductHttpServiceContract::class, AdminShopProductHttpService::class);
        $this->app->bind(AdminShopCouponHttpServiceContract::class, AdminShopCouponHttpService::class);
        $this->app->bind(AdminShopDiscountHttpServiceContract::class, AdminShopDiscountHttpService::class);

        $this->app->bind(AdminPaymentHttpServiceContract::class, AdminPaymentHttpService::class);

        $this->app->bind(AdminWarehouseHttpServiceContract::class, AdminWarehouseHttpService::class);

        $this->app->bind(AdminSettingHttpServiceContract::class, AdminSettingHttpService::class);

        $this->app->bind(AdminHttpServiceContract::class, AdminHttpService::class);
    }
}
