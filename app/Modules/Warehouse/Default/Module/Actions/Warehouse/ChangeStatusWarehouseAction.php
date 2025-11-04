<?php

declare(strict_types=1);

namespace Warehouse\Default\Module\Actions\Warehouse;

use Warehouse\Default\Module\Data\Warehouse\ChangeStatusWarehouseData;
use Warehouse\Default\Module\Dictionaries\WarehouseDictionary;
use Warehouse\Default\Module\Entities\Warehouse;
use Warehouse\Default\Module\Enums\WarehouseStatusEnum;
use Warehouse\Default\Module\Exceptions\Entity\Warehouse\WarehouseNotChangeStatus;

final class ChangeStatusWarehouseAction extends AbstractWarehouseAction
{
    public function __construct(
        public Warehouse $warehouse,
        public ChangeStatusWarehouseData $data
    ) {
        parent::__construct($warehouse);
    }

    public function handle(): void
    {
        if ($this->warehouse->{WarehouseDictionary::FIELD_STATUS} === $this->data->status) {
            return;
        }

        $this->validate();

        match ($this->data->status) {
            WarehouseStatusEnum::NEW => throw new WarehouseNotChangeStatus('The warehouse cannot change the status to NEW'),
            // TODO: добавить обработку статусов
            default => $this->repository->changeStatus($this->warehouse, $this->data)
        };
    }

    public function validate(): void
    {
        parent::validate();

        match ($this->warehouse->{WarehouseDictionary::FIELD_STATUS}) {
            // TODO: добавить обработку статусов
            default => null
        };
    }
}
