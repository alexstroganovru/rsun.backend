<?php

declare(strict_types=1);

namespace Shop\Brand\Module\Services;

use Shop\Brand\Module\Actions\CreateBrandAction;
use Shop\Brand\Module\Data\Brand\CreateBrandData;
use Shop\Brand\Module\Entities\Brand;
use Shop\Brand\Module\Repositories\BrandRepository;
use Shop\Brand\Module\Repositories\Contracts\BrandRepositoryContract;
use Shop\Brand\Module\Services\Contracts\BrandServiceContract;

final class BrandManager
{
    public static function byNew(CreateBrandData $data): BrandServiceContract
    {
        return self::service((new CreateBrandAction($data))->handle());
    }

    // ---

    public static function service(Brand $brand): BrandServiceContract
    {
        return self::factory()
            ->withModel($brand)
            ->make();
    }

    public static function repository(): BrandRepositoryContract
    {
        return new BrandRepository();
        // return app()->make(BrandRepositoryContract::class); // FIXME: NOT IDEAS WHY NOT WORKING
    }

    // ---

    private static function factory(): BrandServiceFactory
    {
        return new BrandServiceFactory();
    }
}
