<?php

declare(strict_types=1);

namespace Shop\Discount\Module\Actions;

final class DeleteDiscountAction extends AbstractDiscountAction
{
    public function handle(): void
    {
        $this->validate();

        $this->repository->delete($this->discount);
    }
}
