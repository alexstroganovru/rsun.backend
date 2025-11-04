<?php

declare(strict_types=1);

namespace Default\Page\Module\Actions\PageComponent;

use Default\Page\Module\Actions\Page\AbstractPageAction;
use Default\Page\Module\Data\PageComponent\CreatePageComponentData;
use Default\Page\Module\Entities\Page;
use Default\Page\Module\Entities\PageComponent;

final class CreatePageComponentAction extends AbstractPageAction
{
    public function __construct(
        public Page $page,
        public CreatePageComponentData $data
    ) {
        parent::__construct($page);
    }

    public function handle(): PageComponent
    {
        $this->validate();

        return $this->repository->component()->create($this->page, $this->data);
    }
}
