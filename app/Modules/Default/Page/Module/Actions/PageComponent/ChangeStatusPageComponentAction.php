<?php

declare(strict_types=1);

namespace Default\Page\Module\Actions\PageComponent;

use Default\Page\Module\Data\PageComponent\ChangeStatusPageComponentData;
use Default\Page\Module\Dictionaries\PageComponentDictionary;
use Default\Page\Module\Entities\Page;
use Default\Page\Module\Entities\PageComponent;
use Default\Page\Module\Enums\PageComponentStatusEnum;
use Default\Page\Module\Exceptions\Entity\PageComponent\PageComponentNotChangeStatus;

final class ChangeStatusPageComponentAction extends AbstractPageComponentAction
{
    public function __construct(
        public Page $page,
        public PageComponent $pageComponent,
        public ChangeStatusPageComponentData $data
    ) {
        parent::__construct($page, $pageComponent);
    }

    public function handle(): void
    {
        if ($this->pageComponent->{PageComponentDictionary::FIELD_STATUS} === $this->data->status) {
            return;
        }

        $this->validate();

        match ($this->data->status) {
            PageComponentStatusEnum::NEW => throw new PageComponentNotChangeStatus('The page company cannot change the status to NEW'),
            // TODO: добавить обработку статусов
            default => $this->repository->component->changeStatus($this->page, $this->pageComponent, $this->data)
        };
    }

    public function validate(): void
    {
        parent::validate();

        match ($this->pageComponent->{PageComponentDictionary::FIELD_STATUS}) {
            // TODO: добавить обработку статусов
            default => null
        };
    }
}
