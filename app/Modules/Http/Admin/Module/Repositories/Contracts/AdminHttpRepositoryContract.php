<?php

declare(strict_types=1);

namespace Http\Admin\Module\Repositories\Contracts;

use Http\Admin\Module\Repositories\Contracts\Crm\AdminCrmHttpRepositoryContract;
use Http\Admin\Module\Repositories\Contracts\Payment\AdminPaymentHttpRepositoryContract;
use Http\Admin\Module\Repositories\Contracts\Project\AdminProjectHttpRepositoryContract;
use Http\Admin\Module\Repositories\Contracts\Setting\AdminSettingHttpRepositoryContract;
use Http\Admin\Module\Repositories\Contracts\Shop\AdminShopHttpRepositoryContract;
use Http\Admin\Module\Repositories\Contracts\Warehouse\AdminWarehouseHttpRepositoryContract;

interface AdminHttpRepositoryContract
{
    public function crm(): AdminCrmHttpRepositoryContract;

    // ---

    public function project(): AdminProjectHttpRepositoryContract;

    // ---

    public function shop(): AdminShopHttpRepositoryContract;

    public function payment(): AdminPaymentHttpRepositoryContract;

    public function warehouse(): AdminWarehouseHttpRepositoryContract;

    // ---

    public function setting(): AdminSettingHttpRepositoryContract;
}
