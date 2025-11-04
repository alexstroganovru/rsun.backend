<?php

declare(strict_types=1);

namespace Shop\Discount\Module\Actions;

use Shop\Discount\Module\Data\Discount\ChangeStatusDiscountData;
use Shop\Discount\Module\Dictionaries\DiscountDictionary;
use Shop\Discount\Module\Entities\Discount;
use Shop\Discount\Module\Enums\DiscountStatusEnum;
use Shop\Discount\Module\Exceptions\Entity\Discount\DiscountNotChangeStatus;

final class ChangeStatusDiscountAction extends AbstractDiscountAction
{
    public function __construct(
        public Discount $discount,
        public ChangeStatusDiscountData $data
    ) {
        parent::__construct($discount);
    }

    public function handle(): void
    {
        if ($this->discount->{DiscountDictionary::FIELD_STATUS} === $this->data->status) {
            return;
        }

        $this->validate();

        match ($this->data->status) {
            DiscountStatusEnum::NEW => throw new DiscountNotChangeStatus('The discount cannot change the status to NEW'),
            // TODO: добавить обработку статусов
            default => $this->repository->changeStatus($this->discount, $this->data)
        };
    }

    public function validate(): void
    {
        parent::validate();

        match ($this->discount->{DiscountDictionary::FIELD_STATUS}) {
            // TODO: добавить обработку статусов
            default => null
        };
    }
}
