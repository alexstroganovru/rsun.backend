<?php

declare(strict_types=1);

namespace Default\Component\Module\Actions;

use Default\Component\Module\Data\ComponentGroup\ChangeStatusComponentGroupData;
use Default\Component\Module\Dictionaries\ComponentGroupDictionary;
use Default\Component\Module\Entities\ComponentGroup;

final class ChangeStatusComponentGroupAction extends AbstractComponentGroupAction
{
    public function __construct(
        public ComponentGroup $componentGroup,
        public ChangeStatusComponentGroupData $data
    ) {
        parent::__construct($componentGroup);
    }

    public function handle(): void
    {
        if ($this->componentGroup->{ComponentGroupDictionary::FIELD_STATUS} === $this->data->status) {
            return;
        }

        $this->validate();

        match ($this->data->status) {
            // TODO: добавить обработку статусов
            default => $this->repository->group()->changeStatus($this->componentGroup, $this->data)
        };
    }

    public function validate(): void
    {
        parent::validate();

        match ($this->componentGroup->{ComponentGroupDictionary::FIELD_STATUS}) {
            // TODO: добавить обработку статусов
            default => null
        };
    }
}
