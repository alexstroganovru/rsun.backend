<?php

declare(strict_types=1);

namespace Warehouse\Default\Module\Providers;

use App\Providers\AbstractModuleServiceProvider;
use Warehouse\Default\Module\Entities\Warehouse;

class WarehouseServiceProvider extends AbstractModuleServiceProvider
{
    protected string $name = 'Warehouse';

    protected string $nameLower = Warehouse::MORPH_ALIAS;

    protected array $morphMap = [Warehouse::class];

    protected bool $hasMigrations = true;

    public function register(): void
    {
        $this->app->register(BindServiceProvider::class);
    }
}
