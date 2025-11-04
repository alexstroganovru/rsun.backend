<?php

declare(strict_types=1);

namespace Shop\Discount\Module\Services;

use Shop\Discount\Module\Entities\Discount;
use Shop\Discount\Module\Services\Contracts\DiscountServiceContract;

final class DiscountServiceFactory
{
    private Discount $discount;

    public function withModel(Discount $discount): self
    {
        $this->discount = $discount;

        return $this;
    }

    public function make(): DiscountServiceContract
    {
        return new DiscountService($this->discount, DiscountManager::repository());
        /*
        return app()->make(DiscountServiceContract::class, [
            'discount' => $this->discount,
            'repository' => DiscountManager::repository(),
        ]);
        // FIXME: NOT IDEAS WHY NOT WORKING
        */
    }
}
