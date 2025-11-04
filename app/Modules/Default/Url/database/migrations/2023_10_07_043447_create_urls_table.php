<?php

declare(strict_types=1);

use App\Dictionaries\ModelDictionary;
use App\Services\Migration;
use Default\Url\Module\Dictionaries\UrlDictionary;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create(UrlDictionary::TABLE, function (Blueprint $table): void {
            $this->addFieldId($table);

            $table->uuid(UrlDictionary::FIELD_PARENT_ID)->nullable();

            $table->uuidMorphs(ModelDictionary::FIELD_MORPH);

            $table->string(UrlDictionary::FIELD_SLUG);

            $table->string(UrlDictionary::FIELD_PATH);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(UrlDictionary::TABLE);
    }
};
