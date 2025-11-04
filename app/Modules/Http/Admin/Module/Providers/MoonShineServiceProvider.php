<?php

declare(strict_types=1);

namespace Http\Admin\Module\Providers;

use App\Enums\LanguageEnum;
use Http\Admin\Module\Exceptions\MoonShinePageNotFound;
use Http\Admin\Module\MoonShine\Layouts\AdminLayout;
use Http\Admin\Module\MoonShine\Resources\Crm\Client\Company\CompanyClientCrmResource;
use Http\Admin\Module\MoonShine\Resources\Crm\Client\Customer\CustomerClientCrmResource;
use Http\Admin\Module\MoonShine\Resources\Crm\Order\OrderCrmResource;
use Http\Admin\Module\MoonShine\Resources\Crm\Request\RequestCrmResource;
use Http\Admin\Module\MoonShine\Resources\Payment\Invoice\InvoicePaymentResource;
use Http\Admin\Module\MoonShine\Resources\Setting\Base\BaseSettingResource;
use Http\Admin\Module\MoonShine\Resources\Setting\Component\ComponentSettingResource;
use Http\Admin\Module\MoonShine\Resources\Setting\User\Role\UserRoleSettingModelResource;
use Http\Admin\Module\MoonShine\Resources\Setting\User\User\UserSettingModelResource;
use Http\Admin\Module\MoonShine\Resources\Shop\Brand\BrandShopResource;
use Http\Admin\Module\MoonShine\Resources\Shop\Category\ShopCategoryResource;
use Http\Admin\Module\MoonShine\Resources\Shop\Coupon\CouponShopResource;
use Http\Admin\Module\MoonShine\Resources\Shop\Discount\DiscountShopResource;
use Http\Admin\Module\MoonShine\Resources\Shop\Product\ShopProductResource;
use Http\Admin\Module\MoonShine\Resources\Warehouse\Product\ProductWarehouseResource;
use Http\Admin\Module\MoonShine\Resources\Warehouse\Warehouse\WarehouseWarehouseResource;
use Illuminate\Support\ServiceProvider;
use MoonShine\Contracts\Core\DependencyInjection\ConfiguratorContract;
use MoonShine\Contracts\Core\DependencyInjection\CoreContract;

class MoonShineServiceProvider extends ServiceProvider
{
    public function boot(CoreContract $core, ConfiguratorContract $config): void
    {
        $config
            ->title('R-SUN Admin')

            ->dir(__DIR__.'/../../MoonShine', 'Http\Admin\MoonShine')
            // ->logo(__DIR__.'/../../resources/assets/image/logo.svg')
            // ->logo(__DIR__.'/../../resources/assets/image/logo-small.svg', small: true)

            ->prefixes('', 'page', 'resource')

            ->notFoundException(MoonShinePageNotFound::class)

            ->useMigrations()
            ->useNotifications()
            ->useDatabaseNotifications()
            ->useProfile()

            ->disk('public')
            ->cacheDriver('redis')

            // ->authEnable()
            ->authDisable()
            ->authPipelines([])

            ->layout(AdminLayout::class)
            // ->changePage(Dashboard::class, CustomDashboard::class)
            // ->changePage(ProfilePage::class, CustomProfilePage::class)

            ->locale(LanguageEnum::RU->getLocale())
            ->locales(LanguageEnum::getLocals());

        // $core->autoload();

        $core
            ->resources([
                // CRM
                OrderCrmResource::class,
                RequestCrmResource::class,
                CustomerClientCrmResource::class,
                CompanyClientCrmResource::class,

                // Shop
                ShopCategoryResource::class,
                ShopProductResource::class,
                BrandShopResource::class,

                CouponShopResource::class,
                DiscountShopResource::class,

                // Payment
                InvoicePaymentResource::class,

                // Warehouse
                WarehouseWarehouseResource::class,
                ProductWarehouseResource::class,

                // Setting
                BaseSettingResource::class,

                ComponentSettingResource::class,

                UserSettingModelResource::class,
                UserRoleSettingModelResource::class,
            ])
            ->pages([
                ...$config->getPages(),
            ]);
    }
}
