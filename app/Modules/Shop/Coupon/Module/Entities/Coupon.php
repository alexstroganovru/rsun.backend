<?php

declare(strict_types=1);

namespace Shop\Coupon\Module\Entities;

use App\Dictionaries\ModelDictionary;
use App\Models\Contracts\HasLog;
use App\Models\Contracts\HasStatus;
use App\Models\Traits\Date\DeleteAt;
use App\Models\Traits\HasAlias;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Shop\Coupon\Database\Factories\CouponFactory;
use Shop\Coupon\Module\Dictionaries\CouponDictionary;
use Shop\Coupon\Module\Enums\CouponStatusEnum;
use Shop\Coupon\Module\Enums\CouponTypeEnum;
use Shop\Coupon\Module\Events\CouponCreated;

/**
 * @mixin IdeHelperCoupon
 */
class Coupon extends AbstractEntity implements HasLog, HasStatus
{
    use DeleteAt;
    use HasAlias;
    use HasFactory;

    public const string MORPH_ALIAS = CouponDictionary::MORPH_ALIAS;

    protected $table = CouponDictionary::TABLE;

    protected $fillable = [
        CouponDictionary::FIELD_TYPE,

        CouponDictionary::FIELD_CODE,

        CouponDictionary::FIELD_TITLE,
        CouponDictionary::FIELD_ANNOTATION,

        CouponDictionary::FIELD_VALUE,

        CouponDictionary::FIELD_LIMIT,
        CouponDictionary::FIELD_IS_MULTI,

        CouponDictionary::FIELD_START_AT,
        CouponDictionary::FIELD_END_AT,
    ];

    protected $guarded = [
        CouponDictionary::FIELD_ID,

        CouponDictionary::FIELD_TYPE,
        CouponDictionary::FIELD_CODE,
    ];

    protected $appends = [
        CouponDictionary::FIELD_APPENDS_IS_EXPIRED,
        CouponDictionary::FIELD_APPENDS_IS_NOT_STARTED,
    ];

    protected $dispatchesEvents = [ModelDictionary::EVENT_BASE_CREATED => CouponCreated::class];

    protected $with = [CouponDictionary::RELATIONSHIP_COUPON_RULE_LIST];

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
        return floatAmount($this->getAttribute(CouponDictionary::FIELD_VALUE));
    }

    public function statusList(): HasMany
    {
        return $this->hasMany(CouponStatus::class, CouponDictionary::FIELD_RELATION_ID)->latest();
    }

    public function lastStatus(): HasOne
    {
        return $this->statusList()->one();
    }

    public function logList(): HasMany
    {
        return $this->hasMany(CouponLog::class, CouponDictionary::FIELD_RELATION_ID)->latest();
    }

    public function lastLog(): HasOne
    {
        return $this->logList()->one();
    }

    public function ruleList(): HasMany
    {
        return $this->hasMany(CouponRule::class, CouponDictionary::FIELD_RELATION_ID)->oldest();
    }

    protected function casts(): array
    {
        return [
            CouponDictionary::FIELD_TYPE => CouponTypeEnum::class,

            CouponDictionary::FIELD_VALUE => 'integer',

            CouponDictionary::FIELD_LIMIT => 'integer',
            CouponDictionary::FIELD_IS_MULTI => 'boolean',

            CouponDictionary::FIELD_START_AT => ModelDictionary::DATE_FORMAT,
            CouponDictionary::FIELD_END_AT => ModelDictionary::DATE_FORMAT,

            CouponDictionary::FIELD_STATUS => CouponStatusEnum::class,

            ...parent::casts(),
        ];
    }

    protected static function newFactory(): CouponFactory
    {
        return CouponFactory::new();
    }
}
