<?php

declare(strict_types=1);

use App\Services\Migration;
use Default\Component\Module\Dictionaries\ComponentBannerDictionary;
use Default\Component\Module\Dictionaries\ComponentBannerElementDictionary;
use Default\Component\Module\Entities\Banner\ComponentBanner;
use Default\Component\Module\Entities\Banner\ComponentBannerElement;
use Default\Component\Module\Enums\Banner\ComponentBannerElementStatusEnum;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create(ComponentBannerDictionary::TABLE, function (Blueprint $table): void {
            $this->addFieldId($table);

            $table->string(ComponentBannerDictionary::FIELD_TEMPLATE)->nullable();

            $this->addTimestamps($table);
        });

        $this->addTableLog(ComponentBanner::class);

        // ---

        Schema::create(ComponentBannerElementDictionary::TABLE, function (Blueprint $table): void {
            $this->addFieldId($table);

            $table->foreignIdFor(ComponentBanner::class, ComponentBannerDictionary::FIELD_RELATION_ID)
                ->nullable()
                ->after(ComponentBannerElementDictionary::FIELD_ID)
                ->constrained(ComponentBannerDictionary::TABLE, ComponentBannerDictionary::FIELD_ID)
                ->cascadeOnDelete();

            $table->string(ComponentBannerElementDictionary::FIELD_TITLE)->nullable();
            $table->string(ComponentBannerElementDictionary::FIELD_LINK)->nullable();

            $this->addFieldStatus($table, ComponentBannerElementDictionary::FIELD_STATUS, default: ComponentBannerElementStatusEnum::default());

            $this->addTimestamps($table);
        });

        $this->addTableStatus(ComponentBannerElement::class);
    }

    public function down(): void
    {
        $this->removeTableStatus(ComponentBannerElement::class);
        Schema::dropIfExists(ComponentBannerElementDictionary::TABLE);

        $this->removeTableLog(ComponentBanner::class);
        Schema::dropIfExists(ComponentBannerDictionary::TABLE);
    }
};
