<?php

declare(strict_types=1);

namespace Default\Company\Module\Repositories\Contracts;

use Default\Company\Module\Data\Company\ChangeStatusCompanyData;
use Default\Company\Module\Data\Company\CreateCompanyData;
use Default\Company\Module\Data\Company\UpdateCompanyData;
use Default\Company\Module\Entities\Company;

interface CompanyRepositoryContract
{
    public function existsById(string $companyId): bool;

    public function findById(string $companyId): Company;

    public function load(Company $company, string|array $relationship = []): Company;

    public function fresh(Company $company): Company;

    public function create(CreateCompanyData $data): Company;

    public function update(Company $company, UpdateCompanyData $data): void;

    public function delete(Company $company): void;

    public function changeStatus(Company $company, ChangeStatusCompanyData $data): void;
}
