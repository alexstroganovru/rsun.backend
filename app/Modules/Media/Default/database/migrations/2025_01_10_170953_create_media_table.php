<?php

declare(strict_types=1);

use App\Dictionaries\ModelDictionary;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Media\Default\Module\Dictionaries\MediaDictionary;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create(MediaDictionary::TABLE, static function (Blueprint $table): void {
            $table->id();

            $table->uuidMorphs(ModelDictionary::FIELD_MORPH);
            $table->uuid()->nullable()->unique();

            $table->string(MediaDictionary::FIELD_COLLECTION_NAME);

            $table->string(MediaDictionary::FIELD_NAME);

            $table->string(MediaDictionary::FIELD_FILE_NAME);
            $table->string(MediaDictionary::FIELD_FILE_MIME_TYPE)->nullable();
            $table->unsignedBigInteger(MediaDictionary::FIELD_FILE_SIZE);

            $table->string(MediaDictionary::FIELD_DISK);
            $table->string(MediaDictionary::FIELD_CONVERSIONS_DISK)->nullable();

            $table->json(MediaDictionary::FIELD_MANIPULATIONS);
            $table->json(MediaDictionary::FIELD_CUSTOM_PROPERTIES);
            $table->json(MediaDictionary::FIELD_GENERATED_CONVERSIONS);
            $table->json(MediaDictionary::FIELD_RESPONSIVE_IMAGES);

            $table->unsignedInteger(MediaDictionary::FIELD_ORDER_COLUMN)->nullable()->index();

            $table->nullableTimestamps();
        });
    }
};
