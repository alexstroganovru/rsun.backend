<?php

declare(strict_types=1);

namespace Shop\Product\Module\Actions;

use Shop\Product\Module\Data\Product\UpdateProductData;
use Shop\Product\Module\Entities\Product;

final class UpdateProductAction extends AbstractProductAction
{
    public function __construct(
        public Product $product,
        public UpdateProductData $data
    ) {
        parent::__construct($product);
    }

    public function handle(): void
    {
        $this->validate();

        $this->repository->update($this->product, $this->data);
    }
}
