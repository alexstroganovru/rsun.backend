<?php

declare(strict_types=1);

namespace Warehouse\Default\Module\Actions\Warehouse;

use Warehouse\Default\Module\Actions\AbstractAction;
use Warehouse\Default\Module\Data\Warehouse\CreateWarehouseData;
use Warehouse\Default\Module\Entities\Warehouse;

final class CreateWarehouseAction extends AbstractAction
{
    public function __construct(public CreateWarehouseData $data)
    {
        parent::__construct();
    }

    public function handle(): Warehouse
    {
        return $this->repository->create($this->data);
    }
}
