<?php

declare(strict_types=1);

namespace Default\Company\Module\Actions;

use Default\Company\Module\Data\Company\UpdateCompanyData;
use Default\Company\Module\Entities\Company;

final class UpdateCompanyAction extends AbstractCompanyAction
{
    public function __construct(
        public Company $company,
        public UpdateCompanyData $data
    ) {
        parent::__construct($company);
    }

    public function handle(): void
    {
        $this->validate();

        $this->repository->update($this->company, $this->data);
    }
}
