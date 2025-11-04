<?php

declare(strict_types=1);

namespace Http\Admin\Module\Services;

use Http\Admin\Module\Services\Contracts\AdminHttpServiceContract;

final class AdminHttpServiceFactory
{
    public function make(): AdminHttpServiceContract
    {
        return new AdminHttpService(AdminHttpManager::repository());
        /*
        return app()->make(AdminHttpServiceContract::class, [
            'repository' => AdminHttpManager::repository(),
        ]);
        // FIXME: NOT IDEAS WHY NOT WORKING
        */
    }
}
