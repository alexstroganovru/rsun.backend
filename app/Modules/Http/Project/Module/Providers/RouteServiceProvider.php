<?php

declare(strict_types=1);

namespace Http\Project\Module\Providers;

use Http\Project\Module\Http\Middleware\NeedsTenant;
use Http\Project\Module\Http\Middleware\View\Menu\ShareMenuCatalog;
use Http\Project\Module\Http\Middleware\View\Menu\ShareMenuHeader;
use Http\Project\Module\Http\Middleware\View\ShareBasket;
use Http\Project\Module\Http\Middleware\View\ShareTemplateDir;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Route;
use Spatie\Multitenancy\Http\Middleware\EnsureValidTenantSession;

class RouteServiceProvider extends ServiceProvider
{
    protected string $name = 'HttpProject';

    private array $tenantMiddlewares = [NeedsTenant::class, EnsureValidTenantSession::class];

    public function map(): void
    {
        $this->mapApiRoutes();
        $this->mapWebRoutes();
    }

    protected function mapWebRoutes(): void
    {
        Route::middleware([
            'web',

            ...$this->tenantMiddlewares,

            ShareTemplateDir::class,

            ShareMenuCatalog::class,
            ShareMenuHeader::class,

            ShareBasket::class,
        ])
            ->name('web.project.')
            ->group(module_path($this->name, 'routes/web.php'));
    }

    protected function mapApiRoutes(): void
    {
        Route::middleware([
            'api',

            StartSession::class,

            ...$this->tenantMiddlewares,
        ])
            ->prefix('api')
            ->name('api.project.')
            ->group(module_path($this->name, 'routes/api.php'));
    }
}
