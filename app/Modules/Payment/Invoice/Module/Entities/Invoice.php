<?php

declare(strict_types=1);

namespace Payment\Invoice\Module\Entities;

use App\Dictionaries\ModelDictionary;
use App\Models\Contracts\HasLog;
use App\Models\Contracts\HasStatus;
use App\Models\Traits\Date\DeleteAt;
use App\Models\Traits\HasAlias;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Payment\Invoice\Database\Factories\InvoiceFactory;
use Payment\Invoice\Module\Dictionaries\InvoiceDictionary;
use Payment\Invoice\Module\Dictionaries\InvoiceItemDictionary;
use Payment\Invoice\Module\Enums\InvoiceStatusEnum;
use Payment\Invoice\Module\Enums\InvoiceTypeEnum;
use Payment\Invoice\Module\Events\InvoiceCreated;

/**
 * @mixin IdeHelperInvoice
 */
class Invoice extends AbstractEntity implements HasLog, HasStatus
{
    use DeleteAt;
    use HasAlias;
    use HasFactory;

    public const string MORPH_ALIAS = InvoiceDictionary::MORPH_ALIAS;

    protected $table = InvoiceDictionary::TABLE;

    protected $fillable = [
        InvoiceDictionary::FIELD_TYPE,

        InvoiceDictionary::FIELD_TITLE,
        InvoiceDictionary::FIELD_DESCRIPTION,
    ];

    protected $with = [InvoiceDictionary::RELATIONSHIP_ITEM_LIST];

    protected $appends = [InvoiceDictionary::FIELD_APPENDS_AMOUNT];

    protected $dispatchesEvents = [ModelDictionary::EVENT_BASE_CREATED => InvoiceCreated::class];

    public function getAmountAttribute(): int
    {
        return $this->itemList->sum(InvoiceItemDictionary::FIELD_APPENDS_AMOUNT);
    }

    public function getAmountFloatAttribute(): float
    {
        return $this->itemList->sum(InvoiceItemDictionary::FIELD_APPENDS_AMOUNT_FLOAT);
    }

    public function statusList(): HasMany
    {
        return $this->hasMany(InvoiceStatus::class, InvoiceDictionary::FIELD_RELATION_ID)->latest();
    }

    public function lastStatus(): HasOne
    {
        return $this->statusList()->one();
    }

    public function logList(): HasMany
    {
        return $this->hasMany(InvoiceLog::class, InvoiceDictionary::FIELD_RELATION_ID)->latest();
    }

    public function lastLog(): HasOne
    {
        return $this->logList()->one();
    }

    public function itemList(): HasMany
    {
        return $this->hasMany(InvoiceItem::class, InvoiceDictionary::FIELD_RELATION_ID);
    }

    protected function casts(): array
    {
        return [
            InvoiceDictionary::FIELD_TYPE => InvoiceTypeEnum::class,

            InvoiceDictionary::FIELD_STATUS => InvoiceStatusEnum::class,

            ...parent::casts(),
        ];
    }

    protected static function newFactory(): InvoiceFactory
    {
        return InvoiceFactory::new();
    }
}
