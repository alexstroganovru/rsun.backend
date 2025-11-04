<?php

declare(strict_types=1);

namespace Warehouse\Default\Module\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Warehouse\Default\Module\Dictionaries\WarehouseDictionary;
use Warehouse\Default\Module\Entities\Warehouse;
use Warehouse\Default\Module\Enums\WarehouseStatusEnum;

final class WarehouseCreated
{
    use Dispatchable;
    use SerializesModels;

    public function __construct(Warehouse $warehouse)
    {
        $warehouse->statusList()->create([WarehouseDictionary::FIELD_STATUS => WarehouseStatusEnum::default()]);
    }
}
