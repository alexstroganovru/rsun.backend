<?php

declare(strict_types=1);

namespace Http\Admin\Module\MoonShine\Resources\Crm;

use Http\Admin\Module\Enums\Contracts\SubgroupEnumContract;
use Http\Admin\Module\Enums\CrmSubgroupEnum;
use Http\Admin\Module\Enums\GroupEnum;
use Http\Admin\Module\MoonShine\Resources\AbstractSubGroupResource;
use Http\Admin\Module\Services\Contracts\Crm\AdminCrmHttpServiceContract;
use MoonShine\Contracts\Core\DependencyInjection\CoreContract;

abstract class AbstractCrmResource extends AbstractSubGroupResource
{
    public GroupEnum $group = GroupEnum::CRM;

    public SubgroupEnumContract|CrmSubgroupEnum $subgroup;

    private readonly AdminCrmHttpServiceContract $crmService;

    public function __construct(CoreContract $core)
    {
        parent::__construct($core);

        $this->crmService = $this->baseService->crm();
    }

    public function getService(): AdminCrmHttpServiceContract
    {
        return $this->crmService;
    }
}
