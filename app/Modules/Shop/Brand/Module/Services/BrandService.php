<?php

declare(strict_types=1);

namespace Shop\Brand\Module\Services;

use Shop\Brand\Module\Actions\ChangeStatusBrandAction;
use Shop\Brand\Module\Actions\DeleteBrandAction;
use Shop\Brand\Module\Actions\UpdateBrandAction;
use Shop\Brand\Module\Data\Brand\ChangeStatusBrandData;
use Shop\Brand\Module\Data\Brand\UpdateBrandData;
use Shop\Brand\Module\Entities\Brand;
use Shop\Brand\Module\Repositories\Contracts\BrandRepositoryContract;
use Shop\Brand\Module\Services\Contracts\BrandServiceContract;

final class BrandService extends AbstractService implements BrandServiceContract
{
    private Brand $brand;

    public function __construct(
        Brand $brand,
        private readonly BrandRepositoryContract $repository,
    ) {
        $this->set($brand);
    }

    public function get(): Brand
    {
        return $this->brand;
    }

    public function set(Brand $brand): self
    {
        $this->brand = $this->repository->load($brand);

        return $this;
    }

    public function refresh(): self
    {
        $this->brand = $this->repository->fresh($this->brand);

        return $this;
    }

    public function update(UpdateBrandData $data, bool $refresh = false): self
    {
        (new UpdateBrandAction($this->brand, $data))->handle();

        return $refresh ? $this->refresh() : $this;
    }

    public function delete(): void
    {
        (new DeleteBrandAction($this->brand))->handle();
    }

    public function changeStatus(ChangeStatusBrandData $data, bool $refresh = false): self
    {
        (new ChangeStatusBrandAction($this->brand, $data))->handle();

        return $refresh ? $this->refresh() : $this;
    }
}
