<?php

declare(strict_types=1);

use App\Services\Migration;
use Default\Component\Module\Dictionaries\ComponentCategoryDictionary;
use Default\Component\Module\Entities\Category\ComponentCategory;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Shop\Category\Module\Dictionaries\CategoryDictionary;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create(ComponentCategoryDictionary::TABLE, function (Blueprint $table): void {
            $this->addFieldId($table);

            $table->uuid(CategoryDictionary::FIELD_RELATION_ID);

            $table->string(ComponentCategoryDictionary::FIELD_TEMPLATE)->nullable();

            $table->integer(ComponentCategoryDictionary::FIELD_PER_PAGE)->default(20);

            $this->addTimestamps($table);
        });

        $this->addTableLog(ComponentCategory::class);
    }

    public function down(): void
    {
        $this->removeTableLog(ComponentCategory::class);
        Schema::dropIfExists(ComponentCategoryDictionary::TABLE);
    }
};
