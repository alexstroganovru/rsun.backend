<?php

declare(strict_types=1);

use App\Services\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Shop\Product\Module\Dictionaries\ProductDictionary;
use Shop\Product\Module\Entities\Product;
use Warehouse\Default\Module\Dictionaries\WarehouseDictionary;
use Warehouse\Default\Module\Entities\Warehouse;
use Warehouse\Product\Module\Dictionaries\WarehouseProductDictionary;
use Warehouse\Product\Module\Entities\WarehouseProduct;
use Warehouse\Product\Module\Enums\WarehouseProductStatusEnum;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create(WarehouseProductDictionary::TABLE, function (Blueprint $table): void {
            $this->addFieldId($table);

            $this->addFieldsForNestedset($table);

            $table->foreignIdFor(Warehouse::class, WarehouseDictionary::FIELD_RELATION_ID)
                ->nullable()
                ->constrained(WarehouseDictionary::TABLE, WarehouseDictionary::FIELD_ID)
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreignIdFor(Product::class, ProductDictionary::FIELD_RELATION_ID)
                ->nullable()
                ->constrained(ProductDictionary::TABLE, ProductDictionary::FIELD_ID)
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->string(WarehouseProductDictionary::FIELD_IDENTIFIER);

            $table->string(WarehouseProductDictionary::FIELD_TITLE)->nullable();

            $this->addFieldPrice(
                $table,
                fieldPrice: WarehouseProductDictionary::FIELD_PRICE,
                fieldCurrency: WarehouseProductDictionary::FIELD_CURRENCY
            );

            $table->integer(WarehouseProductDictionary::FIELD_QUANTITY)->default(0);

            $this->addFieldStatus(
                $table,
                WarehouseProductDictionary::FIELD_STATUS,
                default: WarehouseProductStatusEnum::default()
            );

            $this->addTimestamps($table);
        });

        Schema::table(WarehouseProductDictionary::TABLE, static function (Blueprint $table): void {
            $table->foreignIdFor(WarehouseProduct::class, WarehouseProductDictionary::FIELD_PARENT_ID)
                ->nullable()
                ->after(ProductDictionary::FIELD_RELATION_ID)
                ->constrained(WarehouseProductDictionary::TABLE, WarehouseProductDictionary::FIELD_ID)
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
        });

        $this->addTableStatus(WarehouseProduct::class, default: WarehouseProductStatusEnum::default());

        $this->addTableLog(WarehouseProduct::class);
    }

    public function down(): void
    {
        $this->removeTableLog(WarehouseProduct::class);
        $this->removeTableStatus(WarehouseProduct::class);
        Schema::dropIfExists(WarehouseProductDictionary::TABLE);
    }
};
