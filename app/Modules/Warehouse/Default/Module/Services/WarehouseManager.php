<?php

declare(strict_types=1);

namespace Warehouse\Default\Module\Services;

use Warehouse\Default\Module\Actions\Warehouse\CreateWarehouseAction;
use Warehouse\Default\Module\Data\Warehouse\CreateWarehouseData;
use Warehouse\Default\Module\Entities\Warehouse;
use Warehouse\Default\Module\Repositories\Contracts\WarehouseRepositoryContract;
use Warehouse\Default\Module\Repositories\WarehouseRepository;
use Warehouse\Default\Module\Services\Contracts\WarehouseServiceContract;

final class WarehouseManager
{
    public static function byNew(CreateWarehouseData $data): WarehouseServiceContract
    {
        return self::service((new CreateWarehouseAction($data))->handle());
    }

    // ---

    public static function service(Warehouse $warehouse): WarehouseServiceContract
    {
        return self::factory()
            ->withModel($warehouse)
            ->make();
    }

    public static function repository(): WarehouseRepositoryContract
    {
        return new WarehouseRepository();
        // return app()->make(WarehouseRepositoryContract::class); // FIXME: NOT IDEAS WHY NOT WORKING
    }

    // ---

    private static function factory(): WarehouseServiceFactory
    {
        return new WarehouseServiceFactory();
    }
}
