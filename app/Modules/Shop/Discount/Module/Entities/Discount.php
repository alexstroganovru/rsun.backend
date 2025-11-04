<?php

declare(strict_types=1);

namespace Shop\Discount\Module\Entities;

use App\Dictionaries\ModelDictionary;
use App\Models\Contracts\HasLog;
use App\Models\Contracts\HasStatus;
use App\Models\Traits\Date\DeleteAt;
use App\Models\Traits\HasAlias;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Shop\Discount\Database\Factories\DiscountFactory;
use Shop\Discount\Module\Dictionaries\DiscountDictionary;
use Shop\Discount\Module\Enums\DiscountStatusEnum;
use Shop\Discount\Module\Enums\DiscountTypeEnum;
use Shop\Discount\Module\Events\DiscountCreated;

/**
 * @mixin IdeHelperDiscount
 */
class Discount extends AbstractEntity implements HasLog, HasStatus
{
    use DeleteAt;
    use HasAlias;
    use HasFactory;

    public const string MORPH_ALIAS = DiscountDictionary::MORPH_ALIAS;

    protected $table = DiscountDictionary::TABLE;

    protected $fillable = [
        DiscountDictionary::FIELD_TYPE,

        DiscountDictionary::FIELD_TITLE,
        DiscountDictionary::FIELD_ANNOTATION,

        DiscountDictionary::FIELD_VALUE,

        DiscountDictionary::FIELD_LIMIT,
        DiscountDictionary::FIELD_IS_MULTI,

        DiscountDictionary::FIELD_START_AT,
        DiscountDictionary::FIELD_END_AT,
    ];

    protected $guarded = [
        DiscountDictionary::FIELD_ID,
        DiscountDictionary::FIELD_TYPE,
    ];

    protected $appends = [
        DiscountDictionary::FIELD_APPENDS_IS_EXPIRED,
        DiscountDictionary::FIELD_APPENDS_IS_NOT_STARTED,
    ];

    protected $dispatchesEvents = [ModelDictionary::EVENT_BASE_CREATED => DiscountCreated::class];

    protected $with = [DiscountDictionary::RELATIONSHIP_DISCOUNT_RULE_LIST];

    public function isExpired(): Attribute
    {
        return new Attribute(get: fn () => ! blank($this->end_at) && now() > $this->end_at);
    }

    public function isNotStarted(): Attribute
    {
        return new Attribute(get: fn () => ! blank($this->start_at) && now() < $this->start_at);
    }

    public function getValueFloatAttribute(): float
    {
        return floatAmount($this->getAttribute(DiscountDictionary::FIELD_VALUE));
    }

    public function statusList(): HasMany
    {
        return $this->hasMany(DiscountStatus::class, DiscountDictionary::FIELD_RELATION_ID)->latest();
    }

    public function lastStatus(): HasOne
    {
        return $this->statusList()->one();
    }

    public function logList(): HasMany
    {
        return $this->hasMany(DiscountLog::class, DiscountDictionary::FIELD_RELATION_ID)->latest();
    }

    public function lastLog(): HasOne
    {
        return $this->logList()->one();
    }

    public function ruleList(): HasMany
    {
        return $this->hasMany(DiscountRule::class, DiscountDictionary::FIELD_RELATION_ID)->oldest();
    }

    protected function casts(): array
    {
        return [
            DiscountDictionary::FIELD_TYPE => DiscountTypeEnum::class,

            DiscountDictionary::FIELD_VALUE => 'integer',

            DiscountDictionary::FIELD_IS_MULTI => 'boolean',

            DiscountDictionary::FIELD_START_AT => ModelDictionary::DATE_FORMAT,
            DiscountDictionary::FIELD_END_AT => ModelDictionary::DATE_FORMAT,

            DiscountDictionary::FIELD_STATUS => DiscountStatusEnum::class,

            ...parent::casts(),
        ];
    }

    protected static function newFactory(): DiscountFactory
    {
        return DiscountFactory::new();
    }
}
