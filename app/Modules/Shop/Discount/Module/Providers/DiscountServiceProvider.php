<?php

declare(strict_types=1);

namespace Shop\Discount\Module\Providers;

use App\Providers\AbstractModuleServiceProvider;
use Shop\Discount\Module\Entities\Discount;
use Shop\Discount\Module\Entities\DiscountRule;

class DiscountServiceProvider extends AbstractModuleServiceProvider
{
    protected string $name = 'Discount';

    protected string $nameLower = Discount::MORPH_ALIAS;

    protected array $morphMap = [Discount::class, DiscountRule::class];

    protected bool $hasMigrations = true;

    public function register(): void
    {
        $this->app->register(BindServiceProvider::class);
    }
}
