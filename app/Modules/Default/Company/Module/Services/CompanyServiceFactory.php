<?php

declare(strict_types=1);

namespace Default\Company\Module\Services;

use Default\Company\Module\Entities\Company;
use Default\Company\Module\Services\Contracts\CompanyServiceContract;

final class CompanyServiceFactory
{
    private Company $company;

    public function withModel(Company $company): self
    {
        $this->company = $company;

        return $this;
    }

    public function make(): CompanyServiceContract
    {
        return new CompanyService($this->company, CompanyManager::repository());
        /*
        return app()->make(CompanyServiceContract::class, [
            'company' => $this->company,
            'repository' => CompanyManager::repository(),
        ]);
        // FIXME: NOT IDEAS WHY NOT WORKING
        */
    }
}
