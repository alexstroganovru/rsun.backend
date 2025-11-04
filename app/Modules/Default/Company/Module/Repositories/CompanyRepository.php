<?php

declare(strict_types=1);

namespace Default\Company\Module\Repositories;

use App\Dictionaries\ModelDictionary;
use DB;
use Default\Company\Module\Data\Company\ChangeStatusCompanyData;
use Default\Company\Module\Data\Company\CreateCompanyData;
use Default\Company\Module\Data\Company\Log\ChangeStatusCompanyLogData;
use Default\Company\Module\Data\Company\Log\UpdateCompanyLogData;
use Default\Company\Module\Data\Company\UpdateCompanyData;
use Default\Company\Module\Dictionaries\CompanyDictionary;
use Default\Company\Module\Entities\Company;
use Default\Company\Module\Enums\CompanyLogTypeEnum;
use Default\Company\Module\Enums\CompanyStatusEnum;
use Default\Company\Module\Exceptions\Entity\Company\CompanyNotChangeStatus;
use Default\Company\Module\Exceptions\Entity\Company\CompanyNotCreated;
use Default\Company\Module\Exceptions\Entity\Company\CompanyNotDeleted;
use Default\Company\Module\Exceptions\Entity\Company\CompanyNotFound;
use Default\Company\Module\Exceptions\Entity\Company\CompanyNotUpdated;
use Default\Company\Module\Repositories\Contracts\CompanyRepositoryContract;
use Throwable;

final readonly class CompanyRepository extends AbstractRepository implements CompanyRepositoryContract
{
    private array $defaultRelationships;

    public function __construct()
    {
        $this->defaultRelationships = [];
    }

    public function existsById(string $companyId): bool
    {
        return Company::query()->whereKey($companyId)->exists();
    }

    public function findById(string $companyId): Company
    {
        return Company::query()->whereKey($companyId)->first() ?? throw new CompanyNotFound();
    }

    public function load(Company $company, string|array $relationship = []): Company
    {
        if (is_string($relationship)) {
            $relationship = ! str_contains($relationship, ',') ? [$relationship] : explode(',', $relationship);
        }

        $relationship = collect($relationship)->map(static fn (string $element) => mb_trim($element))->all();

        $company->load(array_unique(array_merge($relationship, $this->defaultRelationships)));

        return $company;
    }

    public function fresh(Company $company): Company
    {
        return $company->fresh();
    }

    public function create(CreateCompanyData $data): Company
    {
        try {
            return DB::transaction(static function () use ($data): Company {
                /** @var Company $company */
                $company = Company::query()->create($data->toArray());

                $company->logList()->create([
                    ModelDictionary::FIELD_LOG_TYPE => CompanyLogTypeEnum::NEW,
                    ModelDictionary::FIELD_DATA => $data,
                ]);

                return $company;
            });
        } catch (Throwable $e) {
            report($e);
            throw new CompanyNotCreated($e->getMessage(), previous: $e);
        }
    }

    public function update(Company $company, UpdateCompanyData $data): void
    {
        try {
            DB::transaction(static function () use ($company, $data): void {
                $company->logList()->create([
                    ModelDictionary::FIELD_LOG_TYPE => CompanyLogTypeEnum::UPDATE,
                    ModelDictionary::FIELD_DATA => UpdateCompanyLogData::from(['new_data' => $data]),
                ]);

                $company->update($data->toArray());
            });
        } catch (Throwable $e) {
            report($e);
            throw new CompanyNotUpdated($e->getMessage(), previous: $e);
        }
    }

    public function delete(Company $company): void
    {
        try {
            DB::transaction(static function () use ($company): void {
                $company->logList()->create([ModelDictionary::FIELD_LOG_TYPE => CompanyLogTypeEnum::DELETE]);
                $company->delete();
            });
        } catch (Throwable $e) {
            report($e);
            throw new CompanyNotDeleted($e->getMessage(), previous: $e);
        }
    }

    public function changeStatus(Company $company, ChangeStatusCompanyData $data): void
    {
        try {
            DB::transaction(static function () use ($company, $data): void {
                $company->logList()->create([
                    ModelDictionary::FIELD_LOG_TYPE => CompanyLogTypeEnum::CHANGE_STATUS,
                    ModelDictionary::FIELD_DATA => ChangeStatusCompanyLogData::from([
                        'old_status' => $company->{CompanyDictionary::FIELD_STATUS} ?? CompanyStatusEnum::default(),
                        'new_status' => $data->status,
                        'data' => $data->data,
                    ]),
                ]);

                $company->statusList()->create([
                    ModelDictionary::FIELD_STATUS => $data->status,
                    ModelDictionary::FIELD_STATUS_NOTES => $data->notes,
                ]);

                $company->forceFill([CompanyDictionary::FIELD_STATUS => $data->status])->save();
            });
        } catch (Throwable $e) {
            report($e);
            throw new CompanyNotChangeStatus($e->getMessage(), previous: $e);
        }
    }
}
