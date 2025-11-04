<?php

declare(strict_types=1);

use App\Dictionaries\ModelDictionary;
use App\Services\Migration;
use Default\Component\Module\Dictionaries\ComponentDictionary;
use Default\Component\Module\Dictionaries\ComponentGroupDictionary;
use Default\Component\Module\Entities\Component;
use Default\Component\Module\Entities\ComponentGroup;
use Default\Component\Module\Enums\ComponentGroupStatusEnum;
use Default\Component\Module\Enums\ComponentStatusEnum;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create(ComponentGroupDictionary::TABLE, function (Blueprint $table): void {
            $this->addFieldId($table);

            $this->addFieldsForNestedset($table);

            $table->string(ModelDictionary::FIELD_SLUG, ModelDictionary::FIELD_SLUG_SIZE)->unique();

            $table->string(ComponentGroupDictionary::FIELD_TITLE);
            $table->text(ComponentGroupDictionary::FIELD_ANNOTATION)->nullable();

            $this->addFieldStatus($table, ComponentGroupDictionary::FIELD_STATUS, default: ComponentGroupStatusEnum::default());

            $this->addTimestamps($table);
        });

        Schema::table(ComponentGroupDictionary::TABLE, static function (Blueprint $table): void {
            $table->foreignIdFor(ComponentGroup::class, ComponentGroupDictionary::FIELD_PARENT_ID)
                ->nullable()
                ->after(ComponentGroupDictionary::FIELD_ID)
                ->constrained(ComponentGroupDictionary::TABLE, ComponentGroupDictionary::FIELD_ID)
                ->nullOnDelete();
        });

        $this->addTableStatus(ComponentGroup::class, default: ComponentGroupStatusEnum::default());

        $this->addTableLog(ComponentGroup::class);

        // ---

        Schema::create(ComponentDictionary::TABLE, function (Blueprint $table): void {
            $this->addFieldId($table);

            $this->addFieldsForNestedset($table);

            $table->foreignIdFor(ComponentGroup::class, ComponentGroupDictionary::FIELD_RELATION_ID)
                ->nullable()
                ->after(ComponentGroupDictionary::FIELD_ID)
                ->constrained(ComponentGroupDictionary::TABLE, ComponentGroupDictionary::FIELD_ID)
                ->nullOnDelete();

            $table->smallInteger(ComponentDictionary::FIELD_TYPE);

            $table->string(ComponentDictionary::FIELD_TITLE);
            $table->text(ComponentDictionary::FIELD_ANNOTATION)->nullable();

            $table->string(ModelDictionary::FIELD_SLUG, ModelDictionary::FIELD_SLUG_SIZE)->unique();

            $this->addFieldStatus($table, ComponentDictionary::FIELD_STATUS, default: ComponentStatusEnum::default());

            $this->addTimestamps($table);
        });

        Schema::table(ComponentDictionary::TABLE, static function (Blueprint $table): void {
            $table->foreignIdFor(Component::class, ComponentDictionary::FIELD_PARENT_ID)
                ->nullable()
                ->after(ComponentDictionary::FIELD_ID)
                ->constrained(ComponentDictionary::TABLE, ComponentDictionary::FIELD_ID)
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
        });

        $this->addTableStatus(Component::class, default: ComponentStatusEnum::default());

        $this->addTableLog(Component::class);
    }

    public function down(): void
    {
        $this->removeTableLog(ComponentGroup::class);
        $this->removeTableStatus(ComponentGroup::class);
        Schema::dropIfExists(ComponentGroupDictionary::TABLE);

        // ---

        $this->removeTableLog(Component::class);
        $this->removeTableStatus(Component::class);
        Schema::dropIfExists(ComponentDictionary::TABLE);
    }
};
