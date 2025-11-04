<?php

declare(strict_types=1);

use App\Dictionaries\ModelDictionary;
use App\Services\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Shop\Brand\Module\Dictionaries\BrandDictionary;
use Shop\Brand\Module\Entities\Brand;
use Shop\Category\Module\Dictionaries\CategoryDictionary;
use Shop\Category\Module\Entities\Category;
use Shop\Product\Module\Dictionaries\ProductCompositeDictionary;
use Shop\Product\Module\Dictionaries\ProductDictionary;
use Shop\Product\Module\Dictionaries\ProductFlagDictionary;
use Shop\Product\Module\Dictionaries\ProductSpecificationDictionary;
use Shop\Product\Module\Dictionaries\ProductSpecificationValueDictionary;
use Shop\Product\Module\Entities\Flag\ProductFlag;
use Shop\Product\Module\Entities\Product;
use Shop\Product\Module\Entities\Specification\ProductSpecification;
use Shop\Product\Module\Enums\ProductStatusEnum;
use Shop\Product\Module\Enums\Specification\ProductSpecificationStatusEnum;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create(ProductDictionary::TABLE, function (Blueprint $table): void {
            $this->addFieldId($table);

            $this->addFieldsForNestedset($table);

            $table->foreignIdFor(Category::class, CategoryDictionary::FIELD_RELATION_ID)
                ->nullable()
                ->constrained(CategoryDictionary::TABLE, CategoryDictionary::FIELD_ID)
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreignIdFor(Brand::class, BrandDictionary::FIELD_RELATION_ID)
                ->nullable()
                ->constrained(BrandDictionary::TABLE, BrandDictionary::FIELD_ID)
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->string(ProductDictionary::FIELD_TITLE);
            $table->text(ProductDictionary::FIELD_ANNOTATION)->nullable();
            $table->longText(ProductDictionary::FIELD_DESCRIPTION)->nullable();

            $table->string(ProductDictionary::FIELD_ARTICLE)->nullable();
            $table->string(ProductDictionary::FIELD_VARIANT)->nullable();

            $table->text(ProductDictionary::FIELD_SPECIFICATION)->nullable();

            $table->integer(ProductDictionary::FIELD_MINIMAL)->default(1);

            $table->string(ProductDictionary::FIELD_UNIT, 10)->nullable();

            $this->addFieldPrice(
                $table,
                fieldPrice: ProductDictionary::FIELD_PRICE,
                fieldCurrency: ProductDictionary::FIELD_CURRENCY
            );

            $this->addFieldStatus($table, ProductDictionary::FIELD_STATUS, default: ProductStatusEnum::default());

            $this->addTimestamps($table);
        });

        Schema::table(ProductDictionary::TABLE, static function (Blueprint $table): void {
            $table->foreignIdFor(Product::class, ProductDictionary::FIELD_PARENT_ID)
                ->nullable()
                ->after(ProductDictionary::FIELD_ID)
                ->constrained(ProductDictionary::TABLE, ProductDictionary::FIELD_ID)
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
        });

        $this->addTableStatus(Product::class, default: ProductStatusEnum::default());

        $this->addTableLog(Product::class);

        // ---

        Schema::create(ProductCompositeDictionary::TABLE, static function (Blueprint $table): void {
            $table->foreignIdFor(Product::class, ProductDictionary::FIELD_PARENT_ID)
                ->constrained(ProductDictionary::TABLE, ProductDictionary::FIELD_ID)
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreignIdFor(Product::class, ProductDictionary::FIELD_RELATION_ID)
                ->constrained(ProductDictionary::TABLE, ProductDictionary::FIELD_ID)
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->integer(ProductCompositeDictionary::FIELD_QUANTITY)->default(0);
        });

        // ---

        Schema::create(ProductFlagDictionary::TABLE, function (Blueprint $table): void {
            $this->addFieldId($table);

            $table->string(ProductFlagDictionary::FIELD_TITLE);
            $table->string(ModelDictionary::FIELD_SLUG, ModelDictionary::FIELD_SLUG_SIZE)->unique();

            $table->string(ProductFlagDictionary::FIELD_BG_COLOR, 7);
            $table->string(ProductFlagDictionary::FIELD_COLOR, 7)
                ->default(ProductFlagDictionary::FIELD_COLOR_DEFAULT);

            $this->addTimestamps($table);
        });

        $this->addTableLog(ProductFlag::class);

        Schema::create(ProductDictionary::TABLE_MANY_FLAGS, static function (Blueprint $table): void {
            $table->foreignIdFor(ProductFlag::class, ProductFlagDictionary::FIELD_RELATION_ID)
                ->constrained(ProductFlagDictionary::TABLE, ProductFlagDictionary::FIELD_ID)
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreignIdFor(Product::class, ProductDictionary::FIELD_RELATION_ID)
                ->constrained(ProductDictionary::TABLE, ProductDictionary::FIELD_ID)
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
        });

        // ---

        Schema::create(ProductSpecificationDictionary::TABLE, function (Blueprint $table): void {
            $this->addFieldId($table);

            $table->string(ProductSpecificationDictionary::FIELD_TITLE);

            $this->addTimestamps($table);
        });

        $this->addTableStatus(ProductSpecification::class, default: ProductSpecificationStatusEnum::default());

        $this->addTableLog(ProductSpecification::class);

        Schema::create(ProductSpecificationValueDictionary::TABLE, function (Blueprint $table): void {
            $this->addFieldId($table);

            $table->foreignIdFor(ProductSpecification::class, ProductSpecificationDictionary::FIELD_RELATION_ID)
                ->constrained(ProductSpecificationDictionary::TABLE, ProductSpecificationDictionary::FIELD_ID)
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreignIdFor(Product::class, ProductDictionary::FIELD_RELATION_ID)
                ->constrained(ProductDictionary::TABLE, ProductDictionary::FIELD_ID)
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->string(ProductSpecificationValueDictionary::FIELD_VALUE);

            $this->addTimestamps($table);
        });

        Schema::create(CategoryDictionary::TABLE_MANY_SPECIFICATIONS, static function (Blueprint $table): void {
            $table->foreignIdFor(Category::class, CategoryDictionary::FIELD_RELATION_ID)
                ->constrained(CategoryDictionary::TABLE, CategoryDictionary::FIELD_ID)
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreignIdFor(ProductSpecification::class, ProductSpecificationDictionary::FIELD_RELATION_ID)
                ->constrained(ProductSpecificationDictionary::TABLE, ProductSpecificationDictionary::FIELD_ID)
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(CategoryDictionary::TABLE_MANY_SPECIFICATIONS);

        Schema::dropIfExists(ProductSpecificationValueDictionary::TABLE);

        $this->removeTableLog(ProductSpecification::class);
        $this->removeTableStatus(ProductSpecification::class);
        Schema::dropIfExists(ProductSpecificationDictionary::TABLE);

        // ---

        Schema::dropIfExists(ProductDictionary::TABLE_MANY_FLAGS);

        $this->removeTableLog(ProductFlag::class);
        Schema::dropIfExists(ProductFlagDictionary::TABLE);

        // ---

        Schema::dropIfExists(ProductCompositeDictionary::TABLE);

        $this->removeTableLog(Product::class);
        $this->removeTableStatus(Product::class);
        Schema::dropIfExists(ProductDictionary::TABLE);
    }
};
