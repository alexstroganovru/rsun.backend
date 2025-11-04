<?php

declare(strict_types=1);

use App\Services\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Shop\Coupon\Module\Dictionaries\CouponDictionary;
use Shop\Coupon\Module\Dictionaries\CouponRuleDictionary;
use Shop\Coupon\Module\Entities\Coupon;
use Shop\Coupon\Module\Enums\CouponRuleSubTypeEnum;
use Shop\Coupon\Module\Enums\CouponStatusEnum;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create(CouponDictionary::TABLE, function (Blueprint $table): void {
            $this->addFieldId($table);

            $table->smallInteger(CouponDictionary::FIELD_TYPE);
            $table->string(CouponDictionary::FIELD_CODE)->unique();

            $table->string(CouponDictionary::FIELD_TITLE)->nullable();
            $table->text(CouponDictionary::FIELD_ANNOTATION)->nullable();

            $table->integer(CouponDictionary::FIELD_VALUE)->default(0);

            $table->integer(CouponDictionary::FIELD_LIMIT)->default(-1);

            $table->boolean(CouponDictionary::FIELD_IS_MULTI)->default(false);

            $table->timestamp(CouponDictionary::FIELD_START_AT)->nullable();
            $table->timestamp(CouponDictionary::FIELD_END_AT)->nullable();

            $this->addFieldStatus($table, CouponDictionary::FIELD_STATUS, default: CouponStatusEnum::default());

            $this->addTimestamps($table);
        });

        $this->addTableStatus(Coupon::class, default: CouponStatusEnum::default());

        $this->addTableLog(Coupon::class);

        Schema::create(CouponRuleDictionary::TABLE, function (Blueprint $table): void {
            $this->addFieldId($table);

            $table->foreignIdFor(Coupon::class, CouponDictionary::FIELD_RELATION_ID)
                ->constrained(CouponDictionary::TABLE, CouponDictionary::FIELD_ID)
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->smallInteger(CouponRuleDictionary::FIELD_TYPE);

            $table->smallInteger(CouponRuleDictionary::FIELD_SUBTYPE)
                ->default(CouponRuleSubTypeEnum::AND->value);

            $table->integer(CouponRuleDictionary::FIELD_VALUE)->default(0);

            $this->addTimestamps($table);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(CouponRuleDictionary::TABLE);

        $this->removeTableLog(Coupon::class);
        $this->removeTableStatus(Coupon::class);
        Schema::dropIfExists(CouponDictionary::TABLE);
    }
};
