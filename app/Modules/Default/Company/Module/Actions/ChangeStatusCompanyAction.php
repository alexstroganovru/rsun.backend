<?php

declare(strict_types=1);

namespace Default\Company\Module\Actions;

use Default\Company\Module\Data\Company\ChangeStatusCompanyData;
use Default\Company\Module\Dictionaries\CompanyDictionary;
use Default\Company\Module\Entities\Company;
use Default\Company\Module\Enums\CompanyStatusEnum;
use Default\Company\Module\Exceptions\Entity\Company\CompanyNotChangeStatus;

final class ChangeStatusCompanyAction extends AbstractCompanyAction
{
    public function __construct(
        public Company $company,
        public ChangeStatusCompanyData $data
    ) {
        parent::__construct($company);
    }

    public function handle(): void
    {
        if ($this->company->{CompanyDictionary::FIELD_STATUS} === $this->data->status) {
            return;
        }

        $this->validate();

        match ($this->data->status) {
            CompanyStatusEnum::NEW => throw new CompanyNotChangeStatus('The company cannot change the status to NEW'),
            // TODO: добавить обработку статусов
            default => $this->repository->changeStatus($this->company, $this->data)
        };
    }

    public function validate(): void
    {
        parent::validate();

        match ($this->company->{CompanyDictionary::FIELD_STATUS}) {
            // TODO: добавить обработку статусов
            default => null
        };
    }
}
