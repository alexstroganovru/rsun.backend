<?php

declare(strict_types=1);

use App\Services\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Warehouse\Default\Module\Dictionaries\WarehouseDictionary;
use Warehouse\Default\Module\Entities\Warehouse;
use Warehouse\Default\Module\Enums\WarehouseStatusEnum;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create(WarehouseDictionary::TABLE, function (Blueprint $table): void {
            $this->addFieldId($table);

            $table->string(WarehouseDictionary::FIELD_TITLE);

            $this->addFieldStatus($table, WarehouseDictionary::FIELD_STATUS, default: WarehouseStatusEnum::default());

            $this->addTimestamps($table);
        });

        $this->addTableStatus(Warehouse::class, default: WarehouseStatusEnum::default());

        $this->addTableLog(Warehouse::class);
    }

    public function down(): void
    {
        $this->removeTableLog(Warehouse::class);
        $this->removeTableStatus(Warehouse::class);
        Schema::dropIfExists(WarehouseDictionary::TABLE);
    }
};
