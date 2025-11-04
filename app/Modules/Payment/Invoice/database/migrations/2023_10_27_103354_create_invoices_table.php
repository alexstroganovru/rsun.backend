<?php

declare(strict_types=1);

use App\Services\Migration;
use Default\User\Module\Dictionaries\UserDictionary;
use Default\User\Module\Entities\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Payment\Invoice\Module\Dictionaries\InvoiceDictionary;
use Payment\Invoice\Module\Dictionaries\InvoiceItemDictionary;
use Payment\Invoice\Module\Entities\Invoice;
use Payment\Invoice\Module\Enums\InvoiceStatusEnum;
use Shop\Product\Module\Dictionaries\ProductDictionary;
use Shop\Product\Module\Entities\Product;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create(InvoiceDictionary::TABLE, function (Blueprint $table): void {
            $this->addFieldId($table);

            $table->foreignIdFor(User::class, UserDictionary::FIELD_RELATION_ID)
                ->nullable()
                ->constrained(UserDictionary::TABLE, UserDictionary::FIELD_ID)
                ->cascadeOnUpdate()
                ->nullOnDelete();

            $table->smallInteger(InvoiceDictionary::FIELD_TYPE);

            $table->string(InvoiceDictionary::FIELD_TITLE)->nullable();
            $table->text(InvoiceDictionary::FIELD_DESCRIPTION)->nullable();

            $this->addFieldStatus($table, InvoiceDictionary::FIELD_STATUS, default: InvoiceStatusEnum::default());

            $this->addTimestamps($table);
        });

        $this->addTableStatus(Invoice::class, default: InvoiceStatusEnum::default());

        $this->addTableLog(Invoice::class);

        // ---

        Schema::create(InvoiceItemDictionary::TABLE, function (Blueprint $table): void {
            $this->addFieldId($table);

            $table->foreignIdFor(Invoice::class, InvoiceDictionary::FIELD_RELATION_ID)
                ->constrained(InvoiceDictionary::TABLE, InvoiceDictionary::FIELD_ID)
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreignIdFor(Product::class, ProductDictionary::FIELD_RELATION_ID)
                ->nullable()
                ->constrained(ProductDictionary::TABLE, ProductDictionary::FIELD_ID)
                ->cascadeOnUpdate()
                ->nullOnDelete();

            $table->string(InvoiceItemDictionary::FIELD_TITLE);
            $table->text(InvoiceItemDictionary::FIELD_ANNOTATION)->nullable();

            $this->addFieldPrice(
                $table,
                fieldPrice: InvoiceItemDictionary::FIELD_PRICE,
                fieldCurrency: InvoiceItemDictionary::FIELD_CURRENCY
            );

            $table->integer(InvoiceItemDictionary::FIELD_DISCOUNT)->default(0);

            $table->integer(InvoiceItemDictionary::FIELD_QUANTITY)->default(1);

            $this->addTimestamps($table);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(InvoiceItemDictionary::TABLE);

        $this->removeTableLog(Invoice::class);
        $this->removeTableStatus(Invoice::class);
        Schema::dropIfExists(InvoiceDictionary::TABLE);
    }
};
