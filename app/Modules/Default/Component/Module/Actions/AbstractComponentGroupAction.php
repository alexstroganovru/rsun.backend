<?php

declare(strict_types=1);

namespace Default\Component\Module\Actions;

use Default\Component\Module\Entities\ComponentGroup;

abstract class AbstractComponentGroupAction extends AbstractAction
{
    public function __construct(
        public ComponentGroup $componentGroup,
    ) {
        parent::__construct();
    }

    public function validate(): void {}
}
