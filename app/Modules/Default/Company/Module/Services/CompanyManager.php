<?php

declare(strict_types=1);

namespace Default\Company\Module\Services;

use Default\Company\Module\Actions\CreateCompanyAction;
use Default\Company\Module\Data\Company\CreateCompanyData;
use Default\Company\Module\Entities\Company;
use Default\Company\Module\Repositories\CompanyRepository;
use Default\Company\Module\Repositories\Contracts\CompanyRepositoryContract;
use Default\Company\Module\Services\Contracts\CompanyServiceContract;

final class CompanyManager
{
    public static function byNew(CreateCompanyData $data): CompanyServiceContract
    {
        return self::service((new CreateCompanyAction($data))->handle());
    }

    // ---

    public static function service(Company $company): CompanyServiceContract
    {
        return self::factory()
            ->withModel($company)
            ->make();
    }

    public static function repository(): CompanyRepositoryContract
    {
        return new CompanyRepository();
        // return app()->make(CompanyRepositoryContract::class); // FIXME: NOT IDEAS WHY NOT WORKING
    }

    // ---

    private static function factory(): CompanyServiceFactory
    {
        return new CompanyServiceFactory();
    }
}
