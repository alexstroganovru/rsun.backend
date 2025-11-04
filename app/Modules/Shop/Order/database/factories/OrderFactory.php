<?php

declare(strict_types=1);

namespace Shop\Order\Database\Factories;

use Default\Company\Module\Dictionaries\CompanyDictionary;
use Illuminate\Database\Eloquent\Factories\Factory;
use Shop\Basket\Module\Dictionaries\BasketDictionary;
use Shop\Order\Module\Entities\Order;

final class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        return [
            BasketDictionary::FIELD_RELATION_ID => null,
            CompanyDictionary::FIELD_RELATION_ID => null,
        ];
    }
}
