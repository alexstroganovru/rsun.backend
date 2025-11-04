<?php

declare(strict_types=1);

namespace Shop\Brand\Module\Actions;

use Shop\Brand\Module\Entities\Brand;

abstract class AbstractBrandAction extends AbstractAction
{
    public function __construct(
        public Brand $brand,
    ) {
        parent::__construct();
    }

    public function validate(): void {}
}
