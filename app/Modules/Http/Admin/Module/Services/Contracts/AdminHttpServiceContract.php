<?php

declare(strict_types=1);

namespace Http\Admin\Module\Services\Contracts;

use Http\Admin\Module\Services\Contracts\Crm\AdminCrmHttpServiceContract;
use Http\Admin\Module\Services\Contracts\Payment\AdminPaymentHttpServiceContract;
use Http\Admin\Module\Services\Contracts\Setting\AdminSettingHttpServiceContract;
use Http\Admin\Module\Services\Contracts\Shop\AdminShopHttpServiceContract;
use Http\Admin\Module\Services\Contracts\Warehouse\AdminWarehouseHttpServiceContract;

interface AdminHttpServiceContract
{
    public function crm(): AdminCrmHttpServiceContract;

    public function shop(): AdminShopHttpServiceContract;

    public function payment(): AdminPaymentHttpServiceContract;

    public function warehouse(): AdminWarehouseHttpServiceContract;

    public function setting(): AdminSettingHttpServiceContract;
}
