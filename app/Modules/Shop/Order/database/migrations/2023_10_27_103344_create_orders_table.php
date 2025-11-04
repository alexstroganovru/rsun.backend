<?php

declare(strict_types=1);

use App\Dictionaries\ModelDictionary;
use App\Services\Migration;
use Default\Company\Module\Dictionaries\CompanyDictionary;
use Default\Company\Module\Entities\Company;
use Default\User\Module\Dictionaries\UserDictionary;
use Default\User\Module\Entities\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Payment\Invoice\Module\Dictionaries\InvoiceDictionary;
use Payment\Invoice\Module\Entities\Invoice;
use Shop\Basket\Module\Dictionaries\BasketDictionary;
use Shop\Basket\Module\Entities\Basket;
use Shop\Coupon\Module\Dictionaries\CouponDictionary;
use Shop\Coupon\Module\Entities\Coupon;
use Shop\Discount\Module\Dictionaries\DiscountDictionary;
use Shop\Discount\Module\Entities\Discount;
use Shop\Order\Module\Dictionaries\OrderContactDictionary;
use Shop\Order\Module\Dictionaries\OrderCouponDictionary;
use Shop\Order\Module\Dictionaries\OrderCouponProductDictionary;
use Shop\Order\Module\Dictionaries\OrderDictionary;
use Shop\Order\Module\Dictionaries\OrderDiscountDictionary;
use Shop\Order\Module\Dictionaries\OrderDiscountProductDictionary;
use Shop\Order\Module\Dictionaries\OrderInvoiceDictionary;
use Shop\Order\Module\Dictionaries\OrderProductDictionary;
use Shop\Order\Module\Entities\Order;
use Shop\Order\Module\Entities\OrderCoupon;
use Shop\Order\Module\Entities\OrderDiscount;
use Shop\Order\Module\Entities\OrderProduct;
use Shop\Order\Module\Enums\OrderStatusEnum;
use Shop\Product\Module\Dictionaries\ProductDictionary;
use Shop\Product\Module\Entities\Product;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create(OrderDictionary::TABLE, function (Blueprint $table): void {
            $this->addFieldId($table);

            $table->foreignIdFor(Basket::class, BasketDictionary::FIELD_RELATION_ID)
                ->nullable()
                ->constrained(BasketDictionary::TABLE, BasketDictionary::FIELD_ID)
                ->cascadeOnUpdate()
                ->nullOnDelete();

            $table->foreignIdFor(User::class, UserDictionary::FIELD_RELATION_ID)
                ->nullable()
                ->constrained(UserDictionary::TABLE, UserDictionary::FIELD_ID)
                ->cascadeOnUpdate()
                ->nullOnDelete();

            $table->foreignIdFor(Company::class, CompanyDictionary::FIELD_RELATION_ID)
                ->nullable()
                ->constrained(CompanyDictionary::TABLE, CompanyDictionary::FIELD_ID)
                ->cascadeOnUpdate()
                ->nullOnDelete();

            $this->addFieldStatus($table, OrderDictionary::FIELD_STATUS, default: OrderStatusEnum::default());

            $this->addTimestamps($table, updatedAt: false);
        });

        $this->addTableStatus(Order::class, default: OrderStatusEnum::default());

        $this->addTableLog(Order::class);

        // ---

        Schema::create(OrderContactDictionary::TABLE, function (Blueprint $table): void {
            $this->addFieldId($table);

            $table->foreignIdFor(Order::class, OrderDictionary::FIELD_RELATION_ID)
                ->unique()
                ->constrained(OrderDictionary::TABLE, OrderDictionary::FIELD_ID)
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->string(OrderContactDictionary::FIELD_PHONE)->nullable();
            $table->string(OrderContactDictionary::FIELD_EMAIL)->nullable();

            $table->string(OrderContactDictionary::FIELD_FIRSTNAME)->nullable();
            $table->string(OrderContactDictionary::FIELD_LASTNAME)->nullable();

            $table->json(ModelDictionary::FIELD_DATA)->nullable();

            $this->addTimestamps($table);
        });

        // ---

        Schema::create(OrderProductDictionary::TABLE, function (Blueprint $table): void {
            $this->addFieldId($table);

            $table->foreignIdFor(Order::class, OrderDictionary::FIELD_RELATION_ID)
                ->constrained(OrderDictionary::TABLE, OrderDictionary::FIELD_ID)
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreignIdFor(Product::class, ProductDictionary::FIELD_RELATION_ID)
                ->nullable()
                ->constrained(ProductDictionary::TABLE, ProductDictionary::FIELD_ID)
                ->cascadeOnUpdate()
                ->nullOnDelete();

            $table->string(OrderProductDictionary::FIELD_TITLE);
            $table->text(OrderProductDictionary::FIELD_ANNOTATION)->nullable();

            $table->integer(OrderProductDictionary::FIELD_BASE_PRICE)->default(0);

            $this->addFieldPrice(
                $table,
                fieldPrice: OrderProductDictionary::FIELD_PRICE,
                fieldCurrency: OrderProductDictionary::FIELD_CURRENCY
            );

            $table->integer(OrderProductDictionary::FIELD_QUANTITY)->default(0);

            $this->addTimestamps($table, deletedAt: false);
        });

        Schema::create(OrderCouponDictionary::TABLE, function (Blueprint $table): void {
            $this->addFieldId($table);

            $table->foreignIdFor(Order::class, OrderDictionary::FIELD_RELATION_ID)
                ->constrained(OrderDictionary::TABLE, OrderDictionary::FIELD_ID)
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreignIdFor(Coupon::class, CouponDictionary::FIELD_RELATION_ID)
                ->constrained(CouponDictionary::TABLE, CouponDictionary::FIELD_ID)
                ->cascadeOnUpdate()
                ->nullOnDelete();

            $table->string(OrderCouponDictionary::FIELD_TITLE);

            $table->integer(OrderCouponDictionary::FIELD_APPLIED_VALUE)->default(0);

            $this->addTimestamps($table);
        });

        Schema::create(OrderCouponProductDictionary::TABLE, function (Blueprint $table): void {
            $this->addFieldId($table);

            $table->foreignIdFor(OrderCoupon::class, OrderCouponDictionary::FIELD_RELATION_ID)
                ->constrained(OrderCouponDictionary::TABLE, OrderCouponDictionary::FIELD_ID)
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreignIdFor(OrderProduct::class, OrderProductDictionary::FIELD_RELATION_ID)
                ->constrained(OrderProductDictionary::TABLE, OrderProductDictionary::FIELD_ID)
                ->cascadeOnUpdate()
                ->nullOnDelete();

            $table->integer(OrderCouponProductDictionary::FIELD_APPLIED_VALUE)->default(0);
        });

        Schema::create(OrderDiscountDictionary::TABLE, function (Blueprint $table): void {
            $this->addFieldId($table);

            $table->foreignIdFor(Order::class, OrderDictionary::FIELD_RELATION_ID)
                ->constrained(OrderDictionary::TABLE, OrderDictionary::FIELD_ID)
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreignIdFor(Discount::class, DiscountDictionary::FIELD_RELATION_ID)
                ->constrained(DiscountDictionary::TABLE, DiscountDictionary::FIELD_ID)
                ->cascadeOnUpdate()
                ->nullOnDelete();

            $table->string(OrderDiscountDictionary::FIELD_TITLE);

            $table->integer(OrderDiscountDictionary::FIELD_APPLIED_VALUE)->default(0);

            $this->addTimestamps($table);
        });

        Schema::create(OrderDiscountProductDictionary::TABLE, function (Blueprint $table): void {
            $this->addFieldId($table);

            $table->foreignIdFor(OrderDiscount::class, OrderDiscountDictionary::FIELD_RELATION_ID)
                ->constrained(OrderDiscountDictionary::TABLE, OrderDiscountDictionary::FIELD_ID)
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreignIdFor(OrderProduct::class, OrderProductDictionary::FIELD_RELATION_ID)
                ->constrained(OrderProductDictionary::TABLE, OrderProductDictionary::FIELD_ID)
                ->cascadeOnUpdate()
                ->nullOnDelete();

            $table->integer(OrderDiscountProductDictionary::FIELD_APPLIED_VALUE)->default(0);
        });

        Schema::create(OrderInvoiceDictionary::TABLE, static function (Blueprint $table): void {
            $table->foreignIdFor(Order::class, OrderDictionary::FIELD_RELATION_ID)
                ->constrained(OrderDictionary::TABLE, OrderDictionary::FIELD_ID)
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreignIdFor(Invoice::class, InvoiceDictionary::FIELD_RELATION_ID)
                ->constrained(InvoiceDictionary::TABLE, InvoiceDictionary::FIELD_ID)
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(OrderInvoiceDictionary::TABLE);
        Schema::dropIfExists(OrderDiscountDictionary::TABLE);
        Schema::dropIfExists(OrderCouponDictionary::TABLE);
        Schema::dropIfExists(OrderProductDictionary::TABLE);

        $this->removeTableLog(Order::class);
        $this->removeTableStatus(Order::class);
        Schema::dropIfExists(OrderDictionary::TABLE);
    }
};
