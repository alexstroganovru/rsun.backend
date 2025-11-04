<?php

declare(strict_types=1);

namespace Shop\Basket\Module\Services;

use Shop\Basket\Module\Entities\Basket;
use Shop\Basket\Module\Services\Contracts\BasketServiceContract;

final class BasketServiceFactory
{
    private Basket $basket;

    public function withModel(Basket $basket): self
    {
        $this->basket = $basket;

        return $this;
    }

    public function make(): BasketServiceContract
    {
        return new BasketService($this->basket, BasketManager::repository());
        /*
        return app()->make(BasketServiceContract::class, [
            'basket' => $this->basket,
            'repository' => BasketManager::repository(),
        ]);
        // FIXME: NOT IDEAS WHY NOT WORKING
        */
    }
}
