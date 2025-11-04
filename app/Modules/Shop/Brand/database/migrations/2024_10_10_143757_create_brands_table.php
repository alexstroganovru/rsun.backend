<?php

declare(strict_types=1);

use App\Services\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Shop\Brand\Module\Dictionaries\BrandDictionary;
use Shop\Brand\Module\Entities\Brand;
use Shop\Brand\Module\Enums\BrandStatusEnum;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create(BrandDictionary::TABLE, function (Blueprint $table): void {
            $this->addFieldId($table);

            $this->addFieldsForNestedset($table);

            $table->string(BrandDictionary::FIELD_TITLE);

            $this->addFieldStatus($table, BrandDictionary::FIELD_STATUS, default: BrandStatusEnum::default());

            $this->addTimestamps($table);
        });

        Schema::table(BrandDictionary::TABLE, static function (Blueprint $table): void {
            $table->foreignIdFor(Brand::class, BrandDictionary::FIELD_PARENT_ID)
                ->nullable()
                ->after(BrandDictionary::FIELD_ID)
                ->constrained(BrandDictionary::TABLE, BrandDictionary::FIELD_ID)
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
        });

        $this->addTableStatus(Brand::class, default: BrandStatusEnum::default());

        $this->addTableLog(Brand::class);
    }

    public function down(): void
    {
        $this->removeTableLog(Brand::class);
        $this->removeTableStatus(Brand::class);
        Schema::dropIfExists(BrandDictionary::TABLE);
    }
};
