<?php

declare(strict_types=1);

use App\Services\Migration;
use Default\Component\Module\Dictionaries\ComponentTextDictionary;
use Default\Component\Module\Entities\Text\ComponentText;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create(ComponentTextDictionary::TABLE, function (Blueprint $table): void {
            $this->addFieldId($table);

            $table->string(ComponentTextDictionary::FIELD_TEMPLATE)->nullable();

            $table->string(ComponentTextDictionary::FIELD_TITLE)->nullable();
            $table->text(ComponentTextDictionary::FIELD_TEXT)->nullable();

            $this->addTimestamps($table);
        });

        $this->addTableLog(ComponentText::class);
    }

    public function down(): void
    {
        $this->removeTableLog(ComponentText::class);
        Schema::dropIfExists(ComponentTextDictionary::TABLE);
    }
};
