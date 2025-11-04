<?php

declare(strict_types=1);

namespace Http\Admin\Module\Services\Setting;

use Http\Admin\Module\Repositories\Contracts\Setting\AdminSettingHttpRepositoryContract;
use Http\Admin\Module\Services\AbstractService;
use Http\Admin\Module\Services\Contracts\Setting\AdminSettingHttpServiceContract;

class AdminSettingHttpService extends AbstractService implements AdminSettingHttpServiceContract
{
    public function __construct(
        private readonly AdminSettingHttpRepositoryContract $repository
    ) {}
}
