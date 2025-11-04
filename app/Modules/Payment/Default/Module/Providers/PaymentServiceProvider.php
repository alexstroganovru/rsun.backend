<?php

declare(strict_types=1);

namespace Payment\Default\Module\Providers;

use App\Providers\AbstractModuleServiceProvider;

class PaymentServiceProvider extends AbstractModuleServiceProvider
{
    protected string $name = 'Payment';

    protected string $nameLower = 'payment';

    protected bool $hasMigrations = true;
}
