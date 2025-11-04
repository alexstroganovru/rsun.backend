<?php

declare(strict_types=1);

namespace Default\Company\Module\Services\Contracts;

use Default\Company\Module\Data\Company\ChangeStatusCompanyData;
use Default\Company\Module\Data\Company\UpdateCompanyData;
use Default\Company\Module\Entities\Company;

interface CompanyServiceContract
{
    public function get(): Company;

    public function set(Company $company): self;

    public function refresh(): self;

    public function update(UpdateCompanyData $data, bool $refresh = false): self;

    public function delete(): void;

    public function changeStatus(ChangeStatusCompanyData $data, bool $refresh = false): self;
}
