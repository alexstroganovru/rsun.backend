<?php

declare(strict_types=1);

namespace Shop\Discount\Module\Providers;

use App\Providers\AbstractBindServiceProvider;
use Shop\Discount\Module\Repositories\Contracts\DiscountRepositoryContract;
use Shop\Discount\Module\Repositories\DiscountRepository;
use Shop\Discount\Module\Services\Contracts\DiscountServiceContract;
use Shop\Discount\Module\Services\DiscountService;

final class BindServiceProvider extends AbstractBindServiceProvider
{
    protected function repositories(): void
    {
        $this->app->bind(DiscountRepositoryContract::class, DiscountRepository::class);
    }

    protected function services(): void
    {
        $this->app->bind(DiscountServiceContract::class, DiscountService::class);
    }
}
