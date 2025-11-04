<?php

declare(strict_types=1);

namespace Default\Company\Module\Services;

use Default\Company\Module\Actions\ChangeStatusCompanyAction;
use Default\Company\Module\Actions\DeleteCompanyAction;
use Default\Company\Module\Actions\UpdateCompanyAction;
use Default\Company\Module\Data\Company\ChangeStatusCompanyData;
use Default\Company\Module\Data\Company\UpdateCompanyData;
use Default\Company\Module\Entities\Company;
use Default\Company\Module\Repositories\Contracts\CompanyRepositoryContract;
use Default\Company\Module\Services\Contracts\CompanyServiceContract;

final class CompanyService extends AbstractService implements CompanyServiceContract
{
    private Company $company;

    public function __construct(
        Company $company,
        private readonly CompanyRepositoryContract $repository,
    ) {
        $this->set($company);
    }

    public function get(): Company
    {
        return $this->company;
    }

    public function set(Company $company): self
    {
        $this->company = $this->repository->load($company);

        return $this;
    }

    public function refresh(): self
    {
        $this->company = $this->repository->fresh($this->company);

        return $this;
    }

    public function update(UpdateCompanyData $data, bool $refresh = false): self
    {
        (new UpdateCompanyAction($this->company, $data))->handle();

        return $refresh ? $this->refresh() : $this;
    }

    public function delete(): void
    {
        (new DeleteCompanyAction($this->company))->handle();
    }

    public function changeStatus(ChangeStatusCompanyData $data, bool $refresh = false): self
    {
        (new ChangeStatusCompanyAction($this->company, $data))->handle();

        return $refresh ? $this->refresh() : $this;
    }
}
