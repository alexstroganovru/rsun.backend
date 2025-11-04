<?php

declare(strict_types=1);

use App\Dictionaries\ModelDictionary;
use App\Services\Migration;
use Default\Url\Module\Dictionaries\UrlDictionary;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Shop\Category\Module\Dictionaries\CategoryDictionary;
use Shop\Category\Module\Entities\Category;
use Shop\Category\Module\Enums\CategoryStatusEnum;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create(CategoryDictionary::TABLE, function (Blueprint $table): void {
            $this->addFieldId($table);

            $this->addFieldsForNestedset($table);

            $table->string(CategoryDictionary::FIELD_TITLE);
            $table->string(ModelDictionary::FIELD_SLUG, ModelDictionary::FIELD_SLUG_SIZE)->unique();

            $table->text(CategoryDictionary::FIELD_ANNOTATION)->nullable();
            $table->longText(CategoryDictionary::FIELD_DESCRIPTION)->nullable();

            $table->string(UrlDictionary::FIELD_PATH)->nullable();

            $this->addFieldStatus($table, CategoryDictionary::FIELD_STATUS, default: CategoryStatusEnum::default());

            $this->addTimestamps($table);
        });

        Schema::table(CategoryDictionary::TABLE, static function (Blueprint $table): void {
            $table->foreignIdFor(Category::class, CategoryDictionary::FIELD_PARENT_ID)
                ->nullable()
                ->after(CategoryDictionary::FIELD_ID)
                ->constrained(CategoryDictionary::TABLE, CategoryDictionary::FIELD_ID)
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
        });

        $this->addTableStatus(Category::class, default: CategoryStatusEnum::default());

        $this->addTableLog(Category::class);
    }

    public function down(): void
    {
        $this->removeTableLog(Category::class);
        $this->removeTableStatus(Category::class);
        Schema::dropIfExists(CategoryDictionary::TABLE);
    }
};
