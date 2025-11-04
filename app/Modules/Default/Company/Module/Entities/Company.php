<?php

declare(strict_types=1);

namespace Default\Company\Module\Entities;

use App\Dictionaries\ModelDictionary;
use App\Models\Contracts\HasLog;
use App\Models\Contracts\HasStatus;
use App\Models\Traits\Date\DeleteAt;
use App\Models\Traits\HasAlias;
use Default\Company\Database\Factories\CompanyFactory;
use Default\Company\Module\Dictionaries\CompanyDictionary;
use Default\Company\Module\Enums\CompanyStatusEnum;
use Default\Company\Module\Enums\CompanyTaxTypeEnum;
use Default\Company\Module\Events\CompanyCreated;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * @mixin IdeHelperCompany
 */
class Company extends AbstractEntity implements HasLog, HasStatus
{
    use DeleteAt;
    use HasAlias;
    use HasFactory;

    public const string MORPH_ALIAS = CompanyDictionary::MORPH_ALIAS;

    protected $table = CompanyDictionary::TABLE;

    protected $fillable = [
        CompanyDictionary::FIELD_INN,
        CompanyDictionary::FIELD_OGRN,
        CompanyDictionary::FIELD_NAME,
        CompanyDictionary::FIELD_TAX,
        CompanyDictionary::FIELD_ADDRESS,
    ];

    protected $dispatchesEvents = [ModelDictionary::EVENT_BASE_CREATED => CompanyCreated::class];

    public function statusList(): HasMany
    {
        return $this->hasMany(CompanyStatus::class, CompanyDictionary::FIELD_RELATION_ID)->latest();
    }

    public function lastStatus(): HasOne
    {
        return $this->statusList()->one();
    }

    public function logList(): HasMany
    {
        return $this->hasMany(CompanyLog::class, CompanyDictionary::FIELD_RELATION_ID)->latest();
    }

    public function lastLog(): HasOne
    {
        return $this->logList()->one();
    }

    protected function casts(): array
    {
        return [
            CompanyDictionary::FIELD_TAX => CompanyTaxTypeEnum::class,

            CompanyDictionary::FIELD_STATUS => CompanyStatusEnum::class,

            ...parent::casts(),
        ];
    }

    protected static function newFactory(): CompanyFactory
    {
        return CompanyFactory::new();
    }
}
