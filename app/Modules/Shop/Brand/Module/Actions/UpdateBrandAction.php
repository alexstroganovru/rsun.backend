<?php

declare(strict_types=1);

namespace Shop\Brand\Module\Actions;

use Shop\Brand\Module\Data\Brand\UpdateBrandData;
use Shop\Brand\Module\Entities\Brand;

final class UpdateBrandAction extends AbstractBrandAction
{
    public function __construct(
        public Brand $brand,
        public UpdateBrandData $data
    ) {
        parent::__construct($brand);
    }

    public function handle(): void
    {
        $this->validate();

        $this->repository->update($this->brand, $this->data);
    }
}
