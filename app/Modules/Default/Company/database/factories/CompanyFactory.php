<?php

declare(strict_types=1);

namespace Default\Company\Database\Factories;

use Default\Company\Module\Dictionaries\CompanyDictionary;
use Default\Company\Module\Entities\Company;
use Default\Company\Module\Enums\CompanyTaxTypeEnum;
use Illuminate\Database\Eloquent\Factories\Factory;

final class CompanyFactory extends Factory
{
    protected $model = Company::class;

    public function definition(): array
    {
        return [
            CompanyDictionary::FIELD_INN => $this->faker->unique()->numberBetween(100000, 999999),
            CompanyDictionary::FIELD_OGRN => $this->faker->unique()->numberBetween(100000, 999999),
            CompanyDictionary::FIELD_NAME => $this->faker->company,
            CompanyDictionary::FIELD_TAX => $this->faker->randomElement(CompanyTaxTypeEnum::cases()),
            CompanyDictionary::FIELD_ADDRESS => $this->faker->address,
        ];
    }
}
