<?php

declare(strict_types=1);

namespace Shop\Basket\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Shop\Basket\Module\Dictionaries\BasketDictionary;
use Shop\Basket\Module\Entities\Basket;

final class BasketFactory extends Factory
{
    protected $model = Basket::class;

    public function definition(): array
    {
        return [
            BasketDictionary::FIELD_SESSION_ID => Str::random(40),
        ];
    }
}
