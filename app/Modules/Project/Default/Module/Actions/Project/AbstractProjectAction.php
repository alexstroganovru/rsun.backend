<?php

declare(strict_types=1);

namespace Project\Default\Module\Actions\Project;

use Project\Default\Module\Actions\AbstractAction;
use Project\Default\Module\Dictionaries\ProjectDictionary;
use Project\Default\Module\Entities\Project;
use Project\Default\Module\Enums\ProjectStatusEnum;
use Project\Default\Module\Exceptions\Rule\Project\ProjectDisableChange;

abstract class AbstractProjectAction extends AbstractAction
{
    public function __construct(
        public Project $project,
    ) {
        parent::__construct();
    }

    public function validate(): void
    {
        ProjectStatusEnum::checkDisableChange($this->project->{ProjectDictionary::FIELD_STATUS}) &&
        throw new ProjectDisableChange();
        // TODO: Добавить это в один класс валидатора повторяется CreateProjectProductAction AttachProjectProductAction CreateProjectMenuAction
    }
}
