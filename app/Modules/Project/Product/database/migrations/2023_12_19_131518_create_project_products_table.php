<?php

declare(strict_types=1);

use App\Services\Migration;
use Default\Page\Module\Dictionaries\PageDictionary;
use Default\Page\Module\Entities\Page;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Project\Default\Module\Dictionaries\ProjectDictionary;
use Project\Default\Module\Entities\Project;
use Project\Product\Module\Dictionaries\ProjectProductDictionary;
use Project\Product\Module\Entities\ProjectProduct;
use Project\Product\Module\Enums\ProjectProductStatusEnum;
use Shop\Product\Module\Dictionaries\ProductDictionary;
use Shop\Product\Module\Entities\Product;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create(ProjectProductDictionary::TABLE, function (Blueprint $table): void {
            $this->addFieldId($table);

            $this->addFieldsForNestedset($table);

            $table->foreignIdFor(Project::class, ProjectDictionary::FIELD_RELATION_ID)
                ->nullable()
                ->constrained(ProjectDictionary::TABLE, ProjectDictionary::FIELD_ID)
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreignIdFor(Page::class, PageDictionary::FIELD_RELATION_ID)
                ->nullable()
                ->constrained(PageDictionary::TABLE, PageDictionary::FIELD_ID)
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreignIdFor(Product::class, ProductDictionary::FIELD_RELATION_ID)
                ->nullable()
                ->constrained(ProductDictionary::TABLE, ProductDictionary::FIELD_ID)
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->string(ProjectProductDictionary::FIELD_TITLE)->nullable();
            $table->text(ProjectProductDictionary::FIELD_ANNOTATION)->nullable();
            $table->longText(ProjectProductDictionary::FIELD_DESCRIPTION)->nullable();

            $table->string(ProjectProductDictionary::FIELD_ARTICLE)->nullable();
            $table->string(ProjectProductDictionary::FIELD_VARIANT)->nullable();

            $table->text(ProjectProductDictionary::FIELD_SPECIFICATION)->nullable();

            $table->integer(ProjectProductDictionary::FIELD_MINIMAL)->default(1);

            $table->string(ProjectProductDictionary::FIELD_UNIT, 10)->nullable();

            $this->addFieldPrice(
                $table,
                fieldPrice: ProjectProductDictionary::FIELD_PRICE,
                fieldCurrency: ProjectProductDictionary::FIELD_CURRENCY
            );

            $this->addFieldStatus(
                $table,
                ProjectProductDictionary::FIELD_STATUS,
                default: ProjectProductStatusEnum::default()
            );

            $this->addTimestamps($table);
        });

        Schema::table(ProjectProductDictionary::TABLE, static function (Blueprint $table): void {
            $table->foreignIdFor(ProjectProduct::class, ProjectProductDictionary::FIELD_PARENT_ID)
                ->nullable()
                ->after(ProductDictionary::FIELD_RELATION_ID)
                ->constrained(ProjectProductDictionary::TABLE, ProjectProductDictionary::FIELD_ID)
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
        });

        $this->addTableStatus(ProjectProduct::class, default: ProjectProductStatusEnum::default());

        $this->addTableLog(ProjectProduct::class);
    }

    public function down(): void
    {
        $this->removeTableLog(ProjectProduct::class);
        $this->removeTableStatus(ProjectProduct::class);
        Schema::dropIfExists(ProjectProductDictionary::TABLE);
    }
};
