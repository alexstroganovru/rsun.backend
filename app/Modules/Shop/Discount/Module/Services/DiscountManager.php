<?php

declare(strict_types=1);

namespace Shop\Discount\Module\Services;

use Shop\Discount\Module\Actions\CreateDiscountAction;
use Shop\Discount\Module\Data\Discount\CreateDiscountData;
use Shop\Discount\Module\Entities\Discount;
use Shop\Discount\Module\Repositories\Contracts\DiscountRepositoryContract;
use Shop\Discount\Module\Repositories\DiscountRepository;
use Shop\Discount\Module\Services\Contracts\DiscountServiceContract;

final class DiscountManager
{
    public static function byNew(CreateDiscountData $data): DiscountServiceContract
    {
        return self::service((new CreateDiscountAction($data))->handle());
    }

    // ---

    public static function service(Discount $discount): DiscountServiceContract
    {
        return self::factory()
            ->withModel($discount)
            ->make();
    }

    public static function repository(): DiscountRepositoryContract
    {
        return new DiscountRepository();
        // return app()->make(DiscountRepositoryContract::class); // FIXME: NOT IDEAS WHY NOT WORKING
    }

    // ---

    private static function factory(): DiscountServiceFactory
    {
        return new DiscountServiceFactory();
    }
}
