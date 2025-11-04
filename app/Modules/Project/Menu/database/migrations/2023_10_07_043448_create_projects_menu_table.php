<?php

declare(strict_types=1);

use App\Dictionaries\ModelDictionary;
use App\Services\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Project\Default\Module\Dictionaries\ProjectDictionary;
use Project\Default\Module\Entities\Project;
use Project\Menu\Module\Dictionaries\ProjectMenuDictionary;
use Project\Menu\Module\Dictionaries\ProjectMenuElementDictionary;
use Project\Menu\Module\Entities\ProjectMenu;
use Project\Menu\Module\Entities\ProjectMenuElement;
use Project\Menu\Module\Enums\ProjectMenuElementStatusEnum;
use Project\Menu\Module\Enums\ProjectMenuStatusEnum;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create(ProjectMenuDictionary::TABLE, function (Blueprint $table): void {
            $this->addFieldId($table);

            $table->foreignIdFor(Project::class, ProjectDictionary::FIELD_RELATION_ID)
                ->nullable()
                ->after(ProjectMenuDictionary::FIELD_ID)
                ->constrained(ProjectDictionary::TABLE, ProjectDictionary::FIELD_ID)
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->string(ProjectMenuDictionary::FIELD_TITLE)->nullable();
            $table->string(ProjectMenuDictionary::FIELD_ANNOTATION)->nullable();

            $table->string(ModelDictionary::FIELD_SLUG, ModelDictionary::FIELD_SLUG_SIZE);

            $this->addFieldStatus($table, ProjectMenuDictionary::FIELD_STATUS, default: ProjectMenuStatusEnum::default());

            $this->addTimestamps($table);
        });

        $this->addTableStatus(ProjectMenu::class, default: ProjectMenuStatusEnum::default());

        $this->addTableLog(ProjectMenu::class);

        // ---

        Schema::create(ProjectMenuElementDictionary::TABLE, function (Blueprint $table): void {
            $this->addFieldId($table);

            $this->addFieldsForNestedset($table);

            $table->foreignIdFor(ProjectMenu::class, ProjectMenuDictionary::FIELD_RELATION_ID)
                ->constrained(ProjectMenuDictionary::TABLE, ProjectMenuDictionary::FIELD_ID)
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->uuidMorphs(ModelDictionary::FIELD_MORPH);

            $table->string(ProjectMenuElementDictionary::FIELD_TITLE);

            $this->addFieldStatus(
                $table,
                ProjectMenuElementDictionary::FIELD_STATUS,
                default: ProjectMenuElementStatusEnum::default()
            );

            $this->addTimestamps($table);
        });

        Schema::table(ProjectMenuElementDictionary::TABLE, static function (Blueprint $table): void {
            $table->foreignIdFor(ProjectMenuElement::class, ProjectMenuElementDictionary::FIELD_PARENT_ID)
                ->nullable()
                ->after(ProjectMenuElementDictionary::FIELD_ID)
                ->constrained(ProjectMenuElementDictionary::TABLE, ProjectMenuElementDictionary::FIELD_ID)
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
        });

        $this->addTableStatus(ProjectMenuElement::class, default: ProjectMenuElementStatusEnum::default());
    }

    public function down(): void
    {
        $this->removeTableStatus(ProjectMenuElement::class);
        Schema::dropIfExists(ProjectMenuElementDictionary::TABLE);

        $this->removeTableLog(ProjectMenu::class);
        $this->removeTableStatus(ProjectMenu::class);
        Schema::dropIfExists(ProjectMenuDictionary::TABLE);
    }
};
