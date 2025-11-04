<?php

declare(strict_types=1);

namespace Default\Component\Module\Actions;

use Default\Component\Module\Data\Component\ChangeStatusComponentData;
use Default\Component\Module\Dictionaries\ComponentDictionary;
use Default\Component\Module\Entities\Component;

final class ChangeStatusComponentAction extends AbstractComponentAction
{
    public function __construct(
        public Component $component,
        public ChangeStatusComponentData $data
    ) {
        parent::__construct($component);
    }

    public function handle(): void
    {
        if ($this->component->{ComponentDictionary::FIELD_STATUS} === $this->data->status) {
            return;
        }

        $this->validate();

        match ($this->data->status) {
            // TODO: добавить обработку статусов
            default => $this->repository->changeStatus($this->component, $this->data)
        };
    }

    public function validate(): void
    {
        parent::validate();

        match ($this->component->{ComponentDictionary::FIELD_STATUS}) {
            // TODO: добавить обработку статусов
            default => null
        };
    }
}
