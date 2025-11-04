<?php

declare(strict_types=1);

namespace Default\Component\Module\Actions;

use Default\Component\Module\Entities\Component;

abstract class AbstractComponentAction extends AbstractAction
{
    public function __construct(
        public Component $component,
    ) {
        parent::__construct();
    }

    public function validate(): void {}
}
