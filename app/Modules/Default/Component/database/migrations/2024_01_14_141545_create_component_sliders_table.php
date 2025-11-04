<?php

declare(strict_types=1);

use App\Services\Migration;
use Default\Component\Module\Dictionaries\ComponentSliderDictionary;
use Default\Component\Module\Dictionaries\ComponentSliderSlideDictionary;
use Default\Component\Module\Entities\Slider\ComponentSlider;
use Default\Component\Module\Entities\Slider\ComponentSliderSlide;
use Default\Component\Module\Enums\Slider\ComponentSliderSlideStatusEnum;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create(ComponentSliderDictionary::TABLE, function (Blueprint $table): void {
            $this->addFieldId($table);

            $table->string(ComponentSliderDictionary::FIELD_TEMPLATE)->nullable();

            $this->addTimestamps($table);
        });

        $this->addTableLog(ComponentSlider::class);

        // ---

        Schema::create(ComponentSliderSlideDictionary::TABLE, function (Blueprint $table): void {
            $this->addFieldId($table);

            $table->foreignIdFor(ComponentSlider::class, ComponentSliderDictionary::FIELD_RELATION_ID)
                ->nullable()
                ->after(ComponentSliderSlideDictionary::FIELD_ID)
                ->constrained(ComponentSliderDictionary::TABLE, ComponentSliderDictionary::FIELD_ID)
                ->cascadeOnDelete();

            $table->string(ComponentSliderSlideDictionary::FIELD_TITLE)->nullable();
            $table->text(ComponentSliderSlideDictionary::FIELD_TEXT)->nullable();
            $table->string(ComponentSliderSlideDictionary::FIELD_LINK)->nullable();

            $this->addFieldStatus($table, ComponentSliderSlideDictionary::FIELD_STATUS, default: ComponentSliderSlideStatusEnum::default());

            $this->addTimestamps($table);
        });

        $this->addTableStatus(ComponentSliderSlide::class);
    }

    public function down(): void
    {
        $this->removeTableStatus(ComponentSliderSlide::class);
        Schema::dropIfExists(ComponentSliderSlideDictionary::TABLE);

        $this->removeTableLog(ComponentSlider::class);
        Schema::dropIfExists(ComponentSliderDictionary::TABLE);
    }
};
