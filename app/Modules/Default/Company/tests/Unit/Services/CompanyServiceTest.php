<?php

declare(strict_types=1);

use Default\Company\Module\Data\Company\ChangeStatusCompanyData;
use Default\Company\Module\Data\Company\UpdateCompanyData;
use Default\Company\Module\Dictionaries\CompanyDictionary;
use Default\Company\Module\Entities\Company;
use Default\Company\Module\Enums\CompanyStatusEnum;
use Default\Company\Module\Enums\CompanyTaxTypeEnum;
use Default\Company\Module\Services\CompanyManager;

uses(Tests\ModulesTestCase::class)
    ->group('services', 'modules', 'modules-default', 'module-company');

beforeEach(function (): void {
    $this->company = createCompany();

    $this->companyService = CompanyManager::service($this->company);
});

test('successfully update company', function (): void {
    $data = UpdateCompanyData::from(makeCompanyData());

    $this->companyService->update($data, refresh: true);

    $findCompany = $this->companyService->get();

    expect($findCompany->inn)->toBe($data->inn)
        ->and($findCompany->ogrn)->toBe($data->ogrn)
        ->and($findCompany->name)->toBe($data->name)
        ->and($findCompany->tax)->toBe($data->tax)
        ->and($findCompany->address)->toBe($data->address);
});

test('successfully delete company', function (): void {
    $this->companyService->delete();

    $existsCompany = Company::query()->whereKey($this->company->getKey())->exists();

    expect($existsCompany)->toBeFalse();
});

test('successfully change status company ---> Moved to ChangeStatusCompanyActionTest', function (): void {
    $this->companyService
        ->changeStatus(ChangeStatusCompanyData::from(['status' => CompanyStatusEnum::ONLINE]));

    expect(true)->toBeTrue();
});

// ---

function makeCompanyData(array $attributes = []): array
{
    return [
        CompanyDictionary::FIELD_INN => Arr::get($attributes, CompanyDictionary::FIELD_INN, fake()->unique()->numberBetween(100000, 999999)),
        CompanyDictionary::FIELD_OGRN => Arr::get($attributes, CompanyDictionary::FIELD_OGRN, fake()->unique()->numberBetween(100000, 999999)),
        CompanyDictionary::FIELD_NAME => Arr::get($attributes, CompanyDictionary::FIELD_NAME, fake()->company),
        CompanyDictionary::FIELD_TAX => Arr::get($attributes, CompanyDictionary::FIELD_TAX, fake()->randomElement(CompanyTaxTypeEnum::cases())),
        CompanyDictionary::FIELD_ADDRESS => Arr::get($attributes, CompanyDictionary::FIELD_ADDRESS, fake()->address),
    ];
}

function createCompany(array $attributes = []): Company
{
    return Company::factory()->create($attributes)->fresh();
}
