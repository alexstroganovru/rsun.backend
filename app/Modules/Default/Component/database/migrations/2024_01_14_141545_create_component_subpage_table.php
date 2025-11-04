<?php

declare(strict_types=1);

use App\Services\Migration;
use Default\Component\Module\Dictionaries\ComponentSubpageDictionary;
use Default\Component\Module\Entities\Subpage\ComponentSubpage;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create(ComponentSubpageDictionary::TABLE, function (Blueprint $table): void {
            $this->addFieldId($table);

            $table->string(ComponentSubpageDictionary::FIELD_TEMPLATE)->nullable();

            $this->addTimestamps($table);
        });

        $this->addTableLog(ComponentSubpage::class);
    }

    public function down(): void
    {
        $this->removeTableLog(ComponentSubpage::class);
        Schema::dropIfExists(ComponentSubpageDictionary::TABLE);
    }
};
