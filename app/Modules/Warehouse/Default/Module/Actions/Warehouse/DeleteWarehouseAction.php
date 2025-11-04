<?php

declare(strict_types=1);

namespace Warehouse\Default\Module\Actions\Warehouse;

final class DeleteWarehouseAction extends AbstractWarehouseAction
{
    public function handle(): void
    {
        $this->validate();

        $this->repository->delete($this->warehouse);
    }
}
