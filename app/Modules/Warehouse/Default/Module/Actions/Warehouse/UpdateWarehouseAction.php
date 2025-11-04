<?php

declare(strict_types=1);

namespace Warehouse\Default\Module\Actions\Warehouse;

use Warehouse\Default\Module\Data\Warehouse\UpdateWarehouseData;
use Warehouse\Default\Module\Entities\Warehouse;

final class UpdateWarehouseAction extends AbstractWarehouseAction
{
    public function __construct(
        public Warehouse $warehouse,
        public UpdateWarehouseData $data
    ) {
        parent::__construct($warehouse);
    }

    public function handle(): void
    {
        $this->validate();

        $this->repository->update($this->warehouse, $this->data);
    }
}
