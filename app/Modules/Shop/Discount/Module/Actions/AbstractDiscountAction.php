<?php

declare(strict_types=1);

namespace Shop\Discount\Module\Actions;

use Shop\Discount\Module\Entities\Discount;

abstract class AbstractDiscountAction extends AbstractAction
{
    public function __construct(public Discount $discount)
    {
        parent::__construct();
    }

    public function validate(): void {}
}
