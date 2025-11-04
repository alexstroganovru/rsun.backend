<?php

declare(strict_types=1);

namespace Warehouse\Default\Module\Services;

use Warehouse\Default\Module\Actions\Warehouse\ChangeStatusWarehouseAction;
use Warehouse\Default\Module\Actions\Warehouse\DeleteWarehouseAction;
use Warehouse\Default\Module\Actions\Warehouse\UpdateWarehouseAction;
use Warehouse\Default\Module\Data\Warehouse\ChangeStatusWarehouseData;
use Warehouse\Default\Module\Data\Warehouse\UpdateWarehouseData;
use Warehouse\Default\Module\Entities\Warehouse;
use Warehouse\Default\Module\Repositories\Contracts\WarehouseRepositoryContract;
use Warehouse\Default\Module\Services\Contracts\WarehouseServiceContract;

final class WarehouseService extends AbstractService implements WarehouseServiceContract
{
    private Warehouse $warehouse;

    public function __construct(
        Warehouse $warehouse,
        private readonly WarehouseRepositoryContract $repository,
    ) {
        $this->set($warehouse);
    }

    public function get(): Warehouse
    {
        return $this->warehouse;
    }

    public function set(Warehouse $warehouse): self
    {
        $this->warehouse = $this->repository->load($warehouse);

        return $this;
    }

    public function refresh(): self
    {
        $this->warehouse = $this->repository->fresh($this->warehouse);

        return $this;
    }

    public function update(UpdateWarehouseData $data, bool $refresh = false): self
    {
        (new UpdateWarehouseAction($this->warehouse, $data))->handle();

        return $refresh ? $this->refresh() : $this;
    }

    public function delete(): void
    {
        (new DeleteWarehouseAction($this->warehouse))->handle();
    }

    public function changeStatus(ChangeStatusWarehouseData $data, bool $refresh = false): self
    {
        (new ChangeStatusWarehouseAction($this->warehouse, $data))->handle();

        return $refresh ? $this->refresh() : $this;
    }
}
