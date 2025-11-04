<?php

declare(strict_types=1);

namespace Default\Component\Module\Services;

use Default\Component\Module\Actions\CreateComponentAction;
use Default\Component\Module\Data\Component\CreateComponentData;
use Default\Component\Module\Entities\Component;
use Default\Component\Module\Repositories\ComponentRepository;
use Default\Component\Module\Repositories\Contracts\ComponentRepositoryContract;
use Default\Component\Module\Services\Contracts\ComponentServiceContract;

final class ComponentManager
{
    public static function byNew(CreateComponentData $data): ComponentServiceContract
    {
        return self::service((new CreateComponentAction($data))->handle());
    }

    // ---

    public static function service(Component $component): ComponentServiceContract
    {
        return self::factory()
            ->withModel($component)
            ->make();
    }

    public static function repository(): ComponentRepositoryContract
    {
        return new ComponentRepository(
            group: ComponentGroupManager::repository(),
        );
        // return app()->make(ComponentRepositoryContract::class); // FIXME: NOT IDEAS WHY NOT WORKING
    }

    // ---

    private static function factory(): ComponentServiceFactory
    {
        return new ComponentServiceFactory();
    }
}
