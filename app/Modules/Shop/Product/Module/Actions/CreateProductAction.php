<?php

declare(strict_types=1);

namespace Shop\Product\Module\Actions;

use Shop\Product\Module\Data\Product\CreateProductData;
use Shop\Product\Module\Entities\Product;

final class CreateProductAction extends AbstractAction
{
    public function __construct(public CreateProductData $data)
    {
        parent::__construct();
    }

    public function handle(): Product
    {
        return $this->repository->create($this->data);
    }
}
