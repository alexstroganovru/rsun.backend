<?php

declare(strict_types=1);

namespace Shop\Order\Module\Entities;

use App\Dictionaries\ModelDictionary;
use App\Models\Contracts\HasLog;
use App\Models\Contracts\HasStatus;
use App\Models\Traits\Date\CreatedAt;
use App\Models\Traits\Date\DeleteAt;
use App\Models\Traits\HasAlias;
use App\Models\Traits\User\HasUser;
use DB;
use Default\Company\Module\Dictionaries\CompanyDictionary;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Payment\Invoice\Module\Dictionaries\InvoiceDictionary;
use Payment\Invoice\Module\Dictionaries\InvoiceItemDictionary;
use Payment\Invoice\Module\Entities\Invoice;
use Shop\Basket\Module\Dictionaries\BasketDictionary;
use Shop\Basket\Module\Entities\Basket;
use Shop\Order\Database\Factories\OrderFactory;
use Shop\Order\Module\Data\Order\OrderAmountsData;
use Shop\Order\Module\Dictionaries\OrderCouponDictionary;
use Shop\Order\Module\Dictionaries\OrderDictionary;
use Shop\Order\Module\Dictionaries\OrderDiscountDictionary;
use Shop\Order\Module\Dictionaries\OrderInvoiceDictionary;
use Shop\Order\Module\Dictionaries\OrderProductDictionary;
use Shop\Order\Module\Enums\OrderStatusEnum;
use Shop\Order\Module\Events\OrderCreated;

/**
 * @mixin IdeHelperOrder
 */
class Order extends AbstractEntity implements HasLog, HasStatus
{
    use CreatedAt;
    use DeleteAt;
    use HasAlias;
    use HasFactory;
    use HasUser;

    public const string MORPH_ALIAS = OrderDictionary::MORPH_ALIAS;

    protected $table = OrderDictionary::TABLE;

    protected $fillable = [
        BasketDictionary::FIELD_RELATION_ID,
        CompanyDictionary::FIELD_RELATION_ID,
    ];

    protected $guarded = [
        OrderDictionary::FIELD_ID,
        BasketDictionary::FIELD_RELATION_ID,
        CompanyDictionary::FIELD_RELATION_ID,
    ];

    protected $hidden = [
        OrderDictionary::FIELD_ID,
        BasketDictionary::FIELD_RELATION_ID,
        CompanyDictionary::FIELD_RELATION_ID,
    ];

    protected $dispatchesEvents = [ModelDictionary::EVENT_BASE_CREATED => OrderCreated::class];

    public function getBasketId(): ?string
    {
        return $this->getAttribute(BasketDictionary::FIELD_RELATION_ID);
    }

    public function getCompanyId(): ?string
    {
        return $this->getAttribute(CompanyDictionary::FIELD_RELATION_ID);
    }

    public function getAmountsAttribute(): OrderAmountsData
    {
        $result = DB::table(OrderProductDictionary::TABLE)
            ->select(OrderDictionary::FIELD_RELATION_ID, DB::raw(sprintf(
                'COALESCE(SUM(%s*%s), 0) as products',
                OrderProductDictionary::FIELD_PRICE,
                OrderProductDictionary::FIELD_QUANTITY
            )))
            ->addSelect([
                'discounts' => DB::table(OrderDiscountDictionary::TABLE)
                    ->selectRaw(sprintf('COALESCE(SUM(%s), 0)', OrderDiscountDictionary::FIELD_APPLIED_VALUE))
                    ->whereColumn(
                        OrderDictionary::FIELD_RELATION_ID,
                        sprintf('%s.%s', OrderProductDictionary::TABLE, OrderDictionary::FIELD_RELATION_ID),
                    )
                    ->limit(1),
                'coupons' => DB::table(OrderCouponDictionary::TABLE)
                    ->selectRaw(sprintf('COALESCE(SUM(%s), 0)', OrderCouponDictionary::FIELD_APPLIED_VALUE))
                    ->whereColumn(
                        OrderDictionary::FIELD_RELATION_ID,
                        sprintf('%s.%s', OrderProductDictionary::TABLE, OrderDictionary::FIELD_RELATION_ID)
                    )
                    ->limit(1),

                'invoices' => DB::table(InvoiceItemDictionary::TABLE)
                    ->selectRaw(sprintf(
                        'COALESCE(SUM(%s*%s), 0)',
                        InvoiceItemDictionary::FIELD_PRICE,
                        InvoiceItemDictionary::FIELD_QUANTITY
                    ))
                    ->whereIn(InvoiceDictionary::FIELD_RELATION_ID, fn ($query) => $query
                        ->select(InvoiceDictionary::FIELD_RELATION_ID)
                        ->from(OrderInvoiceDictionary::TABLE)
                        ->whereColumn(
                            OrderDictionary::FIELD_RELATION_ID,
                            sprintf('%s.%s', OrderProductDictionary::TABLE, OrderDictionary::FIELD_RELATION_ID)
                        )
                    )
                    ->limit(1),
            ])
            ->where(OrderDictionary::FIELD_RELATION_ID, $this->getKey())
            ->groupBy(OrderDictionary::FIELD_RELATION_ID)
            ->first();

        return OrderAmountsData::from($result === null ? [] : [
            'products' => $result->products,
            'discounts' => $result->discounts,
            'coupons' => $result->coupons,
            'invoices' => $result->invoices,
        ]);
    }

    public function statusList(): HasMany
    {
        return $this->hasMany(OrderStatus::class, OrderDictionary::FIELD_RELATION_ID)->latest();
    }

    public function lastStatus(): HasOne
    {
        return $this->statusList()->one();
    }

    public function logList(): HasMany
    {
        return $this->hasMany(OrderLog::class, OrderDictionary::FIELD_RELATION_ID)->latest();
    }

    public function lastLog(): HasOne
    {
        return $this->logList()->one();
    }

    public function basket(): BelongsTo
    {
        return $this->belongsTo(Basket::class, BasketDictionary::FIELD_RELATION_ID);
    }

    public function contact(): HasOne
    {
        return $this->hasOne(OrderContact::class, OrderDictionary::FIELD_RELATION_ID);
    }

    public function productAllList(): HasMany
    {
        return $this->hasMany(OrderProduct::class, OrderDictionary::FIELD_RELATION_ID)->latest();
    }

    public function productList(): HasMany
    {
        return $this->productAllList()->where(OrderProductDictionary::FIELD_QUANTITY, '>', 0);
    }

    public function couponList(): HasMany
    {
        return $this->hasMany(OrderCoupon::class, OrderDictionary::FIELD_RELATION_ID)->oldest();
    }

    public function discountList(): HasMany
    {
        return $this->hasMany(OrderDiscount::class, OrderDictionary::FIELD_RELATION_ID)->oldest();
    }

    public function invoiceList(): BelongsToMany
    {
        return $this->invoiceAllList()->oldest();
    }

    public function invoiceAllList(): BelongsToMany
    {
        return $this->belongsToMany(
            Invoice::class,
            OrderInvoiceDictionary::TABLE,
            OrderDictionary::FIELD_RELATION_ID,
            InvoiceDictionary::FIELD_RELATION_ID,
        );
    }

    protected function casts(): array
    {
        return [
            OrderDictionary::FIELD_STATUS => OrderStatusEnum::class,
        ];
    }

    protected static function newFactory(): OrderFactory
    {
        return OrderFactory::new();
    }
}
