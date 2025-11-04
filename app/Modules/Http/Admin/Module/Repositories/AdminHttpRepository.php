<?php

declare(strict_types=1);

namespace Http\Admin\Module\Repositories;

use Http\Admin\Module\Repositories\Contracts\AdminHttpRepositoryContract;
use Http\Admin\Module\Repositories\Contracts\Payment\AdminPaymentHttpRepositoryContract;
use Http\Admin\Module\Repositories\Contracts\Project\AdminProjectHttpRepositoryContract;
use Http\Admin\Module\Repositories\Contracts\Setting\AdminSettingHttpRepositoryContract;
use Http\Admin\Module\Repositories\Contracts\Shop\AdminShopHttpRepositoryContract;
use Http\Admin\Module\Repositories\Contracts\Warehouse\AdminWarehouseHttpRepositoryContract;
use Http\Admin\Module\Repositories\Crm\AdminCrmHttpRepository;

final readonly class AdminHttpRepository extends AbstractRepository implements AdminHttpRepositoryContract
{
    public function __construct(
        public AdminCrmHttpRepository $crm,

        public AdminProjectHttpRepositoryContract $project,

        public AdminShopHttpRepositoryContract $shop,
        public AdminPaymentHttpRepositoryContract $payment,
        public AdminWarehouseHttpRepositoryContract $warehouse,

        public AdminSettingHttpRepositoryContract $setting
    ) {}

    // CRM

    public function crm(): AdminCrmHttpRepository
    {
        return $this->crm;
    }

    // ---

    public function project(): AdminProjectHttpRepositoryContract
    {
        return $this->project;
    }

    // ---

    public function shop(): AdminShopHttpRepositoryContract
    {
        return $this->shop;
    }

    public function payment(): AdminPaymentHttpRepositoryContract
    {
        return $this->payment;
    }

    public function warehouse(): AdminWarehouseHttpRepositoryContract
    {
        return $this->warehouse;
    }

    // ---

    public function setting(): AdminSettingHttpRepositoryContract
    {
        return $this->setting;
    }
}
