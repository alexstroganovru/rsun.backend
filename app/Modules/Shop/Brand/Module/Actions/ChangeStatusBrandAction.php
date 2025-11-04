<?php

declare(strict_types=1);

namespace Shop\Brand\Module\Actions;

use Shop\Brand\Module\Data\Brand\ChangeStatusBrandData;
use Shop\Brand\Module\Dictionaries\BrandDictionary;
use Shop\Brand\Module\Entities\Brand;
use Shop\Brand\Module\Enums\BrandStatusEnum;
use Shop\Brand\Module\Exceptions\Entity\Brand\BrandNotChangeStatus;

final class ChangeStatusBrandAction extends AbstractBrandAction
{
    public function __construct(
        public Brand $brand,
        public ChangeStatusBrandData $data
    ) {
        parent::__construct($brand);
    }

    public function handle(): void
    {
        if ($this->brand->{BrandDictionary::FIELD_STATUS} === $this->data->status) {
            return;
        }

        $this->validate();

        match ($this->data->status) {
            BrandStatusEnum::NEW => throw new BrandNotChangeStatus('The brand cannot change the status to NEW'),
            // TODO: добавить обработку статусов
            default => $this->repository->changeStatus($this->brand, $this->data)
        };
    }

    public function validate(): void
    {
        parent::validate();

        match ($this->brand->{BrandDictionary::FIELD_STATUS}) {
            // TODO: добавить обработку статусов
            default => null
        };
    }
}
