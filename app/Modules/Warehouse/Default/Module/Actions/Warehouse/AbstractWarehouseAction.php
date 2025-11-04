<?php

declare(strict_types=1);

namespace Warehouse\Default\Module\Actions\Warehouse;

use Warehouse\Default\Module\Actions\AbstractAction;
use Warehouse\Default\Module\Entities\Warehouse;

abstract class AbstractWarehouseAction extends AbstractAction
{
    public function __construct(
        public Warehouse $warehouse,
    ) {
        parent::__construct();
    }

    public function validate(): void {}
}
