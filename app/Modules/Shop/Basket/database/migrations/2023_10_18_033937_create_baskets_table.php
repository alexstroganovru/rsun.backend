<?php

declare(strict_types=1);

use App\Services\Migration;
use Default\User\Module\Dictionaries\UserDictionary;
use Default\User\Module\Entities\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Shop\Basket\Module\Dictionaries\BasketCouponDictionary;
use Shop\Basket\Module\Dictionaries\BasketDictionary;
use Shop\Basket\Module\Dictionaries\BasketDiscountDictionary;
use Shop\Basket\Module\Dictionaries\BasketProductDictionary;
use Shop\Basket\Module\Entities\Basket;
use Shop\Basket\Module\Enums\BasketLogTypeEnum;
use Shop\Coupon\Module\Dictionaries\CouponDictionary;
use Shop\Coupon\Module\Entities\Coupon;
use Shop\Discount\Module\Dictionaries\DiscountDictionary;
use Shop\Discount\Module\Entities\Discount;
use Shop\Product\Module\Dictionaries\ProductDictionary;
use Shop\Product\Module\Entities\Product;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create(BasketDictionary::TABLE, function (Blueprint $table): void {
            $this->addFieldId($table);

            $table->string(BasketDictionary::FIELD_SESSION_ID, length: 64);

            $table->foreignIdFor(User::class, UserDictionary::FIELD_RELATION_ID)
                ->nullable()
                ->constrained(UserDictionary::TABLE, UserDictionary::FIELD_ID)
                ->cascadeOnUpdate()
                ->nullOnDelete();

            $this->addTimestamps($table, updatedAt: false, deletedAt: false);
        });

        $this->addTableLog(Basket::class, default: BasketLogTypeEnum::default());

        Schema::create(BasketProductDictionary::TABLE, function (Blueprint $table): void {
            $this->addFieldId($table);

            $table->foreignIdFor(Basket::class, BasketDictionary::FIELD_RELATION_ID)
                ->constrained(BasketDictionary::TABLE, BasketDictionary::FIELD_ID)
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreignIdFor(Product::class, ProductDictionary::FIELD_RELATION_ID)
                ->nullable()
                ->constrained(ProductDictionary::TABLE, ProductDictionary::FIELD_ID)
                ->cascadeOnUpdate()
                ->nullOnDelete();

            $table->string(BasketProductDictionary::FIELD_TITLE);
            $table->text(BasketProductDictionary::FIELD_ANNOTATION)->nullable();

            $this->addFieldPrice(
                $table,
                fieldPrice: BasketProductDictionary::FIELD_PRICE,
                fieldCurrency: BasketProductDictionary::FIELD_CURRENCY
            );

            $table->integer(BasketProductDictionary::FIELD_QUANTITY)->default(0);

            $this->addTimestamps($table, deletedAt: false);
        });

        Schema::create(BasketCouponDictionary::TABLE, function (Blueprint $table): void {
            $this->addFieldId($table);

            $table->foreignIdFor(Basket::class, BasketDictionary::FIELD_RELATION_ID)
                ->constrained(BasketDictionary::TABLE, BasketDictionary::FIELD_ID)
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreignIdFor(Coupon::class, CouponDictionary::FIELD_RELATION_ID)
                ->constrained(CouponDictionary::TABLE, CouponDictionary::FIELD_ID)
                ->cascadeOnUpdate()
                ->nullOnDelete();

            $table->string(BasketCouponDictionary::FIELD_TITLE);

            $table->integer(BasketCouponDictionary::FIELD_APPLIED_VALUE);

            $this->addTimestamps($table);
        });

        Schema::create(BasketDiscountDictionary::TABLE, function (Blueprint $table): void {
            $this->addFieldId($table);

            $table->foreignIdFor(Basket::class, BasketDictionary::FIELD_RELATION_ID)
                ->constrained(BasketDictionary::TABLE, BasketDictionary::FIELD_ID)
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreignIdFor(Discount::class, DiscountDictionary::FIELD_RELATION_ID)
                ->constrained(DiscountDictionary::TABLE, DiscountDictionary::FIELD_ID)
                ->cascadeOnUpdate()
                ->nullOnDelete();

            $table->string(BasketDiscountDictionary::FIELD_TITLE);

            $table->integer(BasketDiscountDictionary::FIELD_APPLIED_VALUE);

            $this->addTimestamps($table);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(BasketDiscountDictionary::TABLE);
        Schema::dropIfExists(BasketCouponDictionary::TABLE);
        Schema::dropIfExists(BasketProductDictionary::TABLE);

        $this->removeTableLog(Basket::class);
        Schema::dropIfExists(BasketDictionary::TABLE);
    }
};
