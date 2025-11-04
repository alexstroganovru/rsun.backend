<?php

declare(strict_types=1);

use Default\Company\Module\Actions\CreateCompanyAction;
use Default\Company\Module\Data\Company\CreateCompanyData;

uses(Tests\ModulesTestCase::class)
    ->group('actions', 'modules', 'modules-default', 'module-company');

test('successfully create new company', function (): void {
    $data = CreateCompanyData::from(makeCompanyData());

    $company = (new CreateCompanyAction($data))->handle();

    expect($company->inn)->toBe($data->inn)
        ->and($company->ogrn)->toBe($data->ogrn)
        ->and($company->name)->toBe($data->name)
        ->and($company->tax)->toBe($data->tax)
        ->and($company->address)->toBe($data->address);
});
