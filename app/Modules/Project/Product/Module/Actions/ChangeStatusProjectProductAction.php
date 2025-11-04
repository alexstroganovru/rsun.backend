<?php

declare(strict_types=1);

namespace Project\Product\Module\Actions;

use Project\Default\Module\Entities\Project;
use Project\Product\Module\Data\ProjectProduct\ChangeStatusProjectProductData;
use Project\Product\Module\Dictionaries\ProjectProductDictionary;
use Project\Product\Module\Entities\ProjectProduct;
use Project\Product\Module\Enums\ProjectProductStatusEnum;
use Project\Product\Module\Exceptions\Entity\ProjectProduct\ProjectProductNotChangeStatus;

final class ChangeStatusProjectProductAction extends AbstractProjectProductAction
{
    public function __construct(
        public Project $project,
        public ProjectProduct $projectProduct,
        public ChangeStatusProjectProductData $data
    ) {
        parent::__construct($project, $projectProduct);
    }

    public function handle(): void
    {
        if ($this->projectProduct->{ProjectProductDictionary::FIELD_STATUS} === $this->data->status) {
            return;
        }

        $this->validate();

        match ($this->data->status) {
            ProjectProductStatusEnum::NEW => throw new ProjectProductNotChangeStatus('The project product cannot change the status to NEW'),
            // TODO: добавить обработку статусов
            default => $this->repository->changeStatus($this->project, $this->projectProduct, $this->data)
        };
    }

    public function validate(): void
    {
        parent::validate();

        match ($this->projectProduct->{ProjectProductDictionary::FIELD_STATUS}) {
            // TODO: добавить обработку статусов
            default => null
        };
    }
}
