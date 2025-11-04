<?php

declare(strict_types=1);

namespace Http\Admin\Module\Repositories\Payment;

use Http\Admin\Module\Repositories\AbstractRepository;
use Http\Admin\Module\Repositories\Contracts\Payment\AdminPaymentHttpRepositoryContract;

final readonly class AdminPaymentHttpRepository extends AbstractRepository implements AdminPaymentHttpRepositoryContract {}
