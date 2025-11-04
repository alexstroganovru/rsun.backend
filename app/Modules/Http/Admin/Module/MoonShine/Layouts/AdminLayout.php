<?php

declare(strict_types=1);

namespace Http\Admin\Module\MoonShine\Layouts;

use Http\Admin\Module\MoonShine\Pages\Dashboard;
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
use MoonShine\Contracts\ColorManager\ColorManagerContract;
use MoonShine\Laravel\Layouts\AppLayout;
use MoonShine\MenuManager\MenuDivider;
use MoonShine\MenuManager\MenuGroup;
use MoonShine\MenuManager\MenuItem;

final class AdminLayout extends AppLayout
{
    protected function menu(): array
    {
        return [
            MenuItem::make(__('admin.pages.dashboard.titleInMenu'), Dashboard::class, icon: 'home'),

            MenuDivider::make()->setLabel(__('admin.pages.crm.title')),

            MenuItem::make(__('admin.pages.crm.order.title'), OrderCrmResource::class, icon: 'shopping-cart')
                ->badge(0), // TODO: Добавить запрос из DB

            MenuItem::make(__('admin.pages.crm.request.title'), RequestCrmResource::class, icon: 'question-mark-circle')
                ->badge(0), // TODO: Добавить запрос из DB

            MenuGroup::make(__('admin.pages.crm.client.title'), [
                MenuItem::make(__('admin.pages.crm.client.customer.title'), CustomerClientCrmResource::class)
                    ->icon('users'),

                MenuItem::make(__('admin.pages.crm.client.company.title'), CompanyClientCrmResource::class)
                    ->icon('building-office'),
            ], icon: 'user-group'),

            MenuDivider::make()->setLabel('Проект'),

            MenuItem::make('О проекте', '#'),
            // MenuItem::make('Меню', '#')->icon('bars-3'),
            MenuItem::make('Страницы', '#')
                ->icon('document-text'),
            MenuItem::make('Товары', '#')
                ->icon('rectangle-stack'),

            MenuDivider::make(),

            MenuGroup::make(__('admin.pages.shop.title'), [
                MenuItem::make(__('admin.pages.shop.category.title'), ShopCategoryResource::class)->icon('tag'),
                MenuItem::make(__('admin.pages.shop.product.title'), ShopProductResource::class)
                    ->icon('shopping-bag'),
                MenuDivider::make(),
                MenuItem::make(__('admin.pages.shop.brand.title'), BrandShopResource::class)
                    ->icon('briefcase'),
                MenuDivider::make(),
                MenuItem::make(__('admin.pages.shop.coupon.title'), CouponShopResource::class)
                    ->icon('receipt-percent'),
                MenuItem::make(__('admin.pages.shop.discount.title'), DiscountShopResource::class)
                    ->icon('receipt-percent'),
            ], icon: 'shopping-bag'),

            MenuGroup::make(__('admin.pages.payment.title'), [
                MenuItem::make(__('admin.pages.payment.invoice.title'), InvoicePaymentResource::class)
                    ->icon('document-chart-bar'),
            ], icon: 'credit-card'),

            MenuGroup::make(__('admin.pages.warehouse.title'), [
                MenuItem::make(__('admin.pages.warehouse.warehouse.title'), WarehouseWarehouseResource::class)
                    ->icon('building-storefront'),
                MenuItem::make(__('admin.pages.warehouse.product.title'), ProductWarehouseResource::class)
                    ->icon('archive-box'),
            ], icon: 'cube'),

            /*
            MenuGroup::make('Контент', [
                MenuItem::make('Страницы', '#', icon: 'document-text'),
                MenuItem::make('Компоненты', '#', icon: 'puzzle-piece'),
                MenuItem::make('SEO', '#', icon: 'magnifying-glass'),
                MenuItem::make('Медиафайлы', '#', icon: 'photo'),
            ], icon: 'document-duplicate'),
            */

            // ---

            MenuDivider::make(),

            MenuGroup::make(__('admin.pages.setting.title'), [
                MenuItem::make(__('admin.pages.setting.base.title'), BaseSettingResource::class)
                    ->icon('cog'),

                MenuDivider::make(),

                MenuItem::make(__('admin.pages.setting.component.title'), ComponentSettingResource::class)
                    ->icon('window'),

                MenuDivider::make(),

                MenuItem::make(__('admin.pages.setting.user.user.title'), UserSettingModelResource::class)
                    ->icon('users'),
                MenuItem::make(__('admin.pages.setting.user.role.title'), UserRoleSettingModelResource::class)
                    ->icon('key'),
            ], icon: 'wrench-screwdriver'),

            // ...$this->autoloadMenu(),
        ];
    }

    protected function colors(ColorManagerContract $colorManager): void
    {
        parent::colors($colorManager);

        // $colorManager->primary('#00000');
    }

    protected function getFooterMenu(): array
    {
        return [];
    }

    protected function getFooterCopyright(): string
    {
        return 'R-SUN © '.date('Y');
    }
}
