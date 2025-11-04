<?php

declare(strict_types=1);

use App\Services\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Shop\Discount\Module\Dictionaries\DiscountDictionary;
use Shop\Discount\Module\Dictionaries\DiscountRuleDictionary;
use Shop\Discount\Module\Entities\Discount;
use Shop\Discount\Module\Enums\DiscountRuleSubTypeEnum;
use Shop\Discount\Module\Enums\DiscountStatusEnum;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create(DiscountDictionary::TABLE, function (Blueprint $table): void {
            $this->addFieldId($table);

            $table->smallInteger(DiscountDictionary::FIELD_TYPE);

            $table->string(DiscountDictionary::FIELD_TITLE);
            $table->text(DiscountDictionary::FIELD_ANNOTATION)->nullable();

            $table->integer(DiscountDictionary::FIELD_VALUE)->default(0);

            $table->integer(DiscountDictionary::FIELD_LIMIT)->default(-1);

            $table->boolean(DiscountDictionary::FIELD_IS_MULTI)->default(false);

            $table->timestamp(DiscountDictionary::FIELD_START_AT)->nullable();
            $table->timestamp(DiscountDictionary::FIELD_END_AT)->nullable();

            $this->addFieldStatus($table, DiscountDictionary::FIELD_STATUS, default: DiscountStatusEnum::default());

            $this->addTimestamps($table);
        });

        $this->addTableStatus(Discount::class, default: DiscountStatusEnum::default());

        $this->addTableLog(Discount::class);

        Schema::create(DiscountRuleDictionary::TABLE, function (Blueprint $table): void {
            $this->addFieldId($table);

            $table->foreignIdFor(Discount::class, DiscountDictionary::FIELD_RELATION_ID)
                ->constrained(DiscountDictionary::TABLE, DiscountDictionary::FIELD_ID)
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->smallInteger(DiscountRuleDictionary::FIELD_TYPE);

            $table->smallInteger(DiscountRuleDictionary::FIELD_SUBTYPE)->default(DiscountRuleSubTypeEnum::AND->value);

            $table->integer(DiscountRuleDictionary::FIELD_VALUE)->default(0);

            $this->addTimestamps($table);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(DiscountRuleDictionary::TABLE);

        $this->removeTableLog(Discount::class);
        $this->removeTableStatus(Discount::class);
        Schema::dropIfExists(DiscountDictionary::TABLE);
    }
};
