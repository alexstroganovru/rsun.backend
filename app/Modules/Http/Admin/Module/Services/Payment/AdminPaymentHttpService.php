<?php

declare(strict_types=1);

namespace Http\Admin\Module\Services\Payment;

use Http\Admin\Module\Repositories\Contracts\Payment\AdminPaymentHttpRepositoryContract;
use Http\Admin\Module\Services\AbstractService;
use Http\Admin\Module\Services\Contracts\Payment\AdminPaymentHttpServiceContract;

class AdminPaymentHttpService extends AbstractService implements AdminPaymentHttpServiceContract
{
    public function __construct(
        private readonly AdminPaymentHttpRepositoryContract $repository
    ) {}
}
