<?php

declare(strict_types=1);

namespace Shop\Product\Module\Actions;

use Shop\Product\Module\Entities\Product;

abstract class AbstractProductAction extends AbstractAction
{
    public function __construct(
        public Product $product,
    ) {
        parent::__construct();
    }

    public function validate(): void {}
}
