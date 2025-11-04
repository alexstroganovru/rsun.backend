<?php

declare(strict_types=1);

use App\Dictionaries\ModelDictionary;
use App\Services\Migration;
use Default\Seo\Module\Dictionaries\SeoDictionary;
use Default\Seo\Module\Entities\Seo;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create(SeoDictionary::TABLE, function (Blueprint $table): void {
            $this->addFieldId($table);

            $table->uuidMorphs(ModelDictionary::FIELD_MORPH);

            $table->string(SeoDictionary::FIELD_TITLE)->nullable();
            $table->string(SeoDictionary::FIELD_DESCRIPTION)->nullable();
            $table->string(SeoDictionary::FIELD_KEYWORDS)->nullable();

            $this->addTimestamps($table);
        });

        $this->addTableLog(Seo::class);
    }

    public function down(): void
    {
        $this->removeTableLog(Seo::class);
        Schema::dropIfExists(SeoDictionary::TABLE);
    }
};
