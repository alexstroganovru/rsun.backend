<?php

declare(strict_types=1);

namespace Shop\Basket\Module\Actions;

use Shop\Basket\Module\Data\Basket\CreateBasketData;
use Shop\Basket\Module\Entities\Basket;

final class CreateBasketAction extends AbstractAction
{
    public function __construct(public CreateBasketData $data)
    {
        parent::__construct();
    }

    public function handle(): Basket
    {
        return $this->repository->create($this->data);
    }
}
