<?php

declare(strict_types=1);

namespace Default\Page\Module\Actions\Page;

use Default\Page\Module\Actions\AbstractAction;
use Default\Page\Module\Entities\Page;

abstract class AbstractPageAction extends AbstractAction
{
    public function __construct(
        public Page $page,
    ) {
        parent::__construct();
    }

    public function validate(): void {}
}
