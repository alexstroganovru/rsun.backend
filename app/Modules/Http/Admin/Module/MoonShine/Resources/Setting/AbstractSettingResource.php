<?php

declare(strict_types=1);

namespace Http\Admin\Module\MoonShine\Resources\Setting;

use Http\Admin\Module\Enums\GroupEnum;
use Http\Admin\Module\MoonShine\Resources\AbstractSubGroupResource;
use Http\Admin\Module\Services\Contracts\Setting\AdminSettingHttpServiceContract;
use MoonShine\Contracts\Core\DependencyInjection\CoreContract;

abstract class AbstractSettingResource extends AbstractSubGroupResource
{
    public GroupEnum $group = GroupEnum::SETTING;

    private readonly AdminSettingHttpServiceContract $settingService;

    public function __construct(CoreContract $core)
    {
        parent::__construct($core);

        $this->settingService = $this->baseService->setting();
    }

    public function getService(): AdminSettingHttpServiceContract
    {
        return $this->settingService;
    }
}
