<?php

declare(strict_types=1);

use Admin\Default\Module\Entities\AdminUser;
use App\Enums\LanguageEnum;
use Http\Admin\Module\Exceptions\MoonShinePageNotFound;
use Http\Admin\Module\MoonShine\Layouts\AdminLayout;
use Http\Admin\Module\MoonShine\Pages\CrmPage;
use Http\Admin\Module\MoonShine\Pages\Dashboard;
use Http\Admin\Module\MoonShine\Pages\ProfilePage;
use Http\Admin\Module\MoonShine\Pages\ShopPage;
use MoonShine\Laravel\Http\Middleware\Authenticate;
use MoonShine\Laravel\Pages\ErrorPage;
use MoonShine\Laravel\Pages\LoginPage;
use Project\Default\Module\Entities\Project;

return [
    // 'logo' => 'vendor/moonshine/logo.svg',
    // 'logo_small' => 'vendor/moonshine/logo-small.svg',

    // Default flags
    'use_migrations' => true,
    'use_notifications' => true,
    'use_database_notifications' => true,
    'use_profile' => true,

    // Routing
    'domain' => env('MOONSHINE_DOMAIN'),

    // Error handling
    'not_found_exception' => MoonShinePageNotFound::class,

    // Authentication and profile
    'auth' => [
        'enabled' => false,
        'guard' => 'moonshine',
        'model' => AdminUser::class,
        'middleware' => Authenticate::class,
        'pipelines' => [],
    ],

    // Layout, pages, forms
    'layout' => AdminLayout::class,

    'pages' => [
        'dashboard' => Dashboard::class,

        'crm' => CrmPage::class,
        'shop' => ShopPage::class,
        'project' => Project::class,

        'profile' => ProfilePage::class,

        'login' => LoginPage::class,
        'error' => ErrorPage::class,
    ],

    // Localizations
    'locale' => LanguageEnum::RU->getLocale(),
    'locales' => LanguageEnum::getLocals(),
];
