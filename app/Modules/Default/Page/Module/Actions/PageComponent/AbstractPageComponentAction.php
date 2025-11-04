<?php

declare(strict_types=1);

namespace Default\Page\Module\Actions\PageComponent;

use Default\Page\Module\Actions\Page\AbstractPageAction;
use Default\Page\Module\Entities\Page;
use Default\Page\Module\Entities\PageComponent;

abstract class AbstractPageComponentAction extends AbstractPageAction
{
    public function __construct(
        public Page $page,
        public PageComponent $pageComponent,
    ) {
        parent::__construct($page);
    }
}
