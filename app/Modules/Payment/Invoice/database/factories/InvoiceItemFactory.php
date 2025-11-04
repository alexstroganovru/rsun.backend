<?php

declare(strict_types=1);

namespace Payment\Invoice\database\factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Payment\Invoice\Module\Dictionaries\InvoiceItemDictionary;
use Payment\Invoice\Module\Entities\InvoiceItem;

final class InvoiceItemFactory extends Factory
{
    protected $model = InvoiceItem::class;

    public function definition(): array
    {
        return [
            InvoiceItemDictionary::FIELD_TITLE => $this->faker->title,
            InvoiceItemDictionary::FIELD_ANNOTATION => $this->faker->sentence,

            InvoiceItemDictionary::FIELD_PRICE => random_int(500, 2500),
            InvoiceItemDictionary::FIELD_DISCOUNT => random_int(50, 250),
            InvoiceItemDictionary::FIELD_QUANTITY => random_int(1, 10),
        ];
    }
}
