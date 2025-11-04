<?php

declare(strict_types=1);

namespace Warehouse\Default\Module\Services\Contracts;

use Warehouse\Default\Module\Data\Warehouse\ChangeStatusWarehouseData;
use Warehouse\Default\Module\Data\Warehouse\UpdateWarehouseData;
use Warehouse\Default\Module\Entities\Warehouse;

interface WarehouseServiceContract
{
    public function get(): Warehouse;

    public function set(Warehouse $warehouse): self;

    public function refresh(): self;

    public function update(UpdateWarehouseData $data, bool $refresh = false): self;

    public function delete(): void;

    public function changeStatus(ChangeStatusWarehouseData $data, bool $refresh = false): self;
}
