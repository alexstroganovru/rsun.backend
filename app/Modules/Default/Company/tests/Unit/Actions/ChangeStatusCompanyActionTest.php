<?php

declare(strict_types=1);

use Default\Company\Module\Actions\ChangeStatusCompanyAction;
use Default\Company\Module\Data\Company\ChangeStatusCompanyData;
use Default\Company\Module\Dictionaries\CompanyDictionary;
use Default\Company\Module\Entities\Company;
use Default\Company\Module\Enums\CompanyStatusEnum;
use Default\Company\Module\Exceptions\Entity\Company\CompanyNotChangeStatus;

uses(Tests\ModulesTestCase::class)
    ->group('actions', 'modules', 'modules-default', 'module-company');

beforeEach(function (): void {
    $this->companyEntity = createCompany();
});

test('should throw an error when trying to change company status to New', function (): void {
    $status = CompanyStatusEnum::NEW;

    $this->companyEntity->forceFill([CompanyDictionary::FIELD_STATUS => CompanyStatusEnum::OFFLINE])->save();

    (new ChangeStatusCompanyAction($this->companyEntity, ChangeStatusCompanyData::from(['status' => $status])))->handle();
})
    ->throws(CompanyNotChangeStatus::class);

test('successfully change company status to Online', function (): void {
    $status = CompanyStatusEnum::ONLINE;

    (new ChangeStatusCompanyAction($this->companyEntity, ChangeStatusCompanyData::from(['status' => $status])))->handle();

    /** @var Company $findCompany */
    $findCompany = $this->companyEntity->fresh();

    expect($findCompany->{CompanyDictionary::FIELD_STATUS})->toBe($status);
});

test('successfully change company status to Offline', function (): void {
    $status = CompanyStatusEnum::OFFLINE;

    (new ChangeStatusCompanyAction($this->companyEntity, ChangeStatusCompanyData::from(['status' => $status])))->handle();

    /** @var Company $findCompany */
    $findCompany = $this->companyEntity->fresh();

    expect($findCompany->{CompanyDictionary::FIELD_STATUS})->toBe($status);
});
