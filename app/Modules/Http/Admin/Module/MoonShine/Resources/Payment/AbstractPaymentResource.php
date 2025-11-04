<?php

declare(strict_types=1);

namespace Http\Admin\Module\MoonShine\Resources\Payment;

use Http\Admin\Module\Enums\Contracts\SubgroupEnumContract;
use Http\Admin\Module\Enums\GroupEnum;
use Http\Admin\Module\Enums\PaymentSubgroupEnum;
use Http\Admin\Module\MoonShine\Resources\AbstractCrudGroupResource;
use Http\Admin\Module\Services\Contracts\Payment\AdminPaymentHttpServiceContract;
use MoonShine\Contracts\Core\DependencyInjection\CoreContract;

abstract class AbstractPaymentResource extends AbstractCrudGroupResource
{
    public GroupEnum $group = GroupEnum::PAYMENT;

    public SubgroupEnumContract|PaymentSubgroupEnum $subgroup;

    private readonly AdminPaymentHttpServiceContract $paymentService;

    public function __construct(CoreContract $core)
    {
        parent::__construct($core);

        $this->paymentService = $this->baseService->payment();
    }

    public function getService(): AdminPaymentHttpServiceContract
    {
        return $this->paymentService;
    }
}
