<?php

declare(strict_types=1);

use App\Services\Migration;
use Default\Component\Module\Dictionaries\ComponentMultiDictionary;
use Default\Component\Module\Entities\Multi\ComponentMulti;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create(ComponentMultiDictionary::TABLE, function (Blueprint $table): void {
            $this->addFieldId($table);

            $table->string(ComponentMultiDictionary::FIELD_TEMPLATE)->nullable();

            $this->addTimestamps($table);
        });

        $this->addTableLog(ComponentMulti::class);
    }

    public function down(): void
    {
        $this->removeTableLog(ComponentMulti::class);
        Schema::dropIfExists(ComponentMultiDictionary::TABLE);
    }
};
