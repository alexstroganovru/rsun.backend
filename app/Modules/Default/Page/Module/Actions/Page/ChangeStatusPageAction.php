<?php

declare(strict_types=1);

namespace Default\Page\Module\Actions\Page;

use Default\Page\Module\Data\Page\ChangeStatusPageData;
use Default\Page\Module\Dictionaries\PageDictionary;
use Default\Page\Module\Entities\Page;
use Default\Page\Module\Enums\PageStatusEnum;
use Default\Page\Module\Exceptions\Entity\Page\PageNotChangeStatus;

final class ChangeStatusPageAction extends AbstractPageAction
{
    public function __construct(
        public Page $page,
        public ChangeStatusPageData $data
    ) {
        parent::__construct($page);
    }

    public function handle(): void
    {
        if ($this->page->{PageDictionary::FIELD_STATUS} === $this->data->status) {
            return;
        }

        $this->validate();

        match ($this->data->status) {
            PageStatusEnum::NEW => throw new PageNotChangeStatus('The page cannot change the status to NEW'),
            // TODO: добавить обработку статусов
            default => $this->repository->changeStatus($this->page, $this->data)
        };
    }

    public function validate(): void
    {
        parent::validate();

        match ($this->page->{PageDictionary::FIELD_STATUS}) {
            // TODO: добавить обработку статусов
            default => null
        };
    }
}
