<?php

declare(strict_types=1);

namespace Default\Component\Module\Services;

use Default\Component\Module\Entities\ComponentGroup;
use Default\Component\Module\Repositories\ComponentGroupRepository;
use Default\Component\Module\Repositories\Contracts\ComponentGroupRepositoryContract;
use Default\Component\Module\Services\Contracts\ComponentGroupServiceContract;

final class ComponentGroupManager
{
    public static function service(ComponentGroup $componentGroup): ComponentGroupServiceContract
    {
        return self::factory()
            ->withModel($componentGroup)
            ->make();
    }

    public static function repository(): ComponentGroupRepositoryContract
    {
        return new ComponentGroupRepository();
        // return app()->make(ComponentGroupRepositoryContract::class); // FIXME: NOT IDEAS WHY NOT WORKING
    }

    // ---

    private static function factory(): ComponentGroupServiceFactory
    {
        return new ComponentGroupServiceFactory();
    }
}
