<?php

declare(strict_types=1);

namespace Http\Admin\Module\MoonShine\Resources\Warehouse;

use Http\Admin\Module\Enums\GroupEnum;
use Http\Admin\Module\MoonShine\Resources\AbstractSubGroupResource;
use Http\Admin\Module\Services\Contracts\Warehouse\AdminWarehouseHttpServiceContract;
use MoonShine\Contracts\Core\DependencyInjection\CoreContract;

abstract class AbstractWarehouseResource extends AbstractSubGroupResource
{
    public GroupEnum $group = GroupEnum::WAREHOUSE;

    private readonly AdminWarehouseHttpServiceContract $warehouseService;

    public function __construct(CoreContract $core)
    {
        parent::__construct($core);

        $this->warehouseService = $this->baseService->warehouse();
    }

    public function getService(): AdminWarehouseHttpServiceContract
    {
        return $this->warehouseService;
    }
}
