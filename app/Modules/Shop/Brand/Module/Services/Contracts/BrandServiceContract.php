<?php

declare(strict_types=1);

namespace Shop\Brand\Module\Services\Contracts;

use Shop\Brand\Module\Data\Brand\ChangeStatusBrandData;
use Shop\Brand\Module\Data\Brand\UpdateBrandData;
use Shop\Brand\Module\Entities\Brand;

interface BrandServiceContract
{
    public function get(): Brand;

    public function set(Brand $brand): self;

    public function refresh(): self;

    public function update(UpdateBrandData $data, bool $refresh = false): self;

    public function delete(): void;

    public function changeStatus(ChangeStatusBrandData $data, bool $refresh = false): self;
}
