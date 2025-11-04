<?php

declare(strict_types=1);

namespace Shop\Discount\Module\Actions;

use Shop\Discount\Module\Data\Discount\CreateDiscountData;
use Shop\Discount\Module\Entities\Discount;

final class CreateDiscountAction extends AbstractAction
{
    public function __construct(public CreateDiscountData $data)
    {
        parent::__construct();
    }

    public function handle(): Discount
    {
        return $this->repository->create($this->data);
    }
}
