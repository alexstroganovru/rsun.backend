<?php

declare(strict_types=1);

namespace Shop\Discount\Module\Actions;

use Shop\Discount\Module\Data\Discount\UpdateDiscountData;
use Shop\Discount\Module\Entities\Discount;

final class UpdateDiscountAction extends AbstractDiscountAction
{
    public function __construct(
        public Discount $discount,
        public UpdateDiscountData $data
    ) {
        parent::__construct($discount);
    }

    public function handle(): void
    {
        $this->validate();

        $this->repository->update($this->discount, $this->data);
    }
}
