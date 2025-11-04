<?php

declare(strict_types=1);

namespace Payment\Invoice\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Payment\Invoice\Module\Dictionaries\InvoiceDictionary;
use Payment\Invoice\Module\Entities\Invoice;
use Payment\Invoice\Module\Enums\InvoiceTypeEnum;

final class InvoiceFactory extends Factory
{
    protected $model = Invoice::class;

    public function definition(): array
    {
        return [
            InvoiceDictionary::FIELD_TYPE => $this->faker->randomElement(InvoiceTypeEnum::cases()),

            InvoiceDictionary::FIELD_TITLE => $this->faker->sentence,
            InvoiceDictionary::FIELD_DESCRIPTION => $this->faker->paragraph,
        ];
    }
}
