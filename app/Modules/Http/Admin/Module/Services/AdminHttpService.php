<?php

declare(strict_types=1);

namespace Http\Admin\Module\Services;

use Http\Admin\Module\Repositories\Contracts\AdminHttpRepositoryContract;
use Http\Admin\Module\Services\Contracts\AdminHttpServiceContract;
use Http\Admin\Module\Services\Contracts\Crm\AdminCrmHttpServiceContract;
use Http\Admin\Module\Services\Contracts\Payment\AdminPaymentHttpServiceContract;
use Http\Admin\Module\Services\Contracts\Project\AdminProjectHttpServiceContract;
use Http\Admin\Module\Services\Contracts\Setting\AdminSettingHttpServiceContract;
use Http\Admin\Module\Services\Contracts\Shop\AdminShopHttpServiceContract;
use Http\Admin\Module\Services\Contracts\Warehouse\AdminWarehouseHttpServiceContract;
use Http\Admin\Module\Services\Crm\AdminCrmHttpService;
use Http\Admin\Module\Services\Payment\AdminPaymentHttpService;
use Http\Admin\Module\Services\Project\AdminProjectHttpService;
use Http\Admin\Module\Services\Setting\AdminSettingHttpService;
use Http\Admin\Module\Services\Shop\AdminShopHttpService;
use Http\Admin\Module\Services\Warehouse\AdminWarehouseHttpService;

class AdminHttpService extends AbstractService implements AdminHttpServiceContract
{
    public function __construct(
        private readonly AdminHttpRepositoryContract $repository
    ) {}

    public function crm(): AdminCrmHttpServiceContract
    {
        return new AdminCrmHttpService($this->repository->crm());
    }

    // ---

    public function project(): AdminProjectHttpServiceContract
    {
        return new AdminProjectHttpService($this->repository->project());
    }

    // ---

    public function shop(): AdminShopHttpServiceContract
    {
        return new AdminShopHttpService($this->repository->shop());
    }

    public function payment(): AdminPaymentHttpServiceContract
    {
        return new AdminPaymentHttpService($this->repository->payment());
    }

    public function warehouse(): AdminWarehouseHttpServiceContract
    {
        return new AdminWarehouseHttpService($this->repository->warehouse());
    }

    // ---

    public function setting(): AdminSettingHttpServiceContract
    {
        return new AdminSettingHttpService($this->repository->setting());
    }
}
