<?php

declare(strict_types=1);

use App\Services\Migration;
use Default\Component\Module\Dictionaries\ComponentDictionary;
use Default\Page\Module\Dictionaries\PageComponentDictionary;
use Default\Page\Module\Dictionaries\PageDictionary;
use Default\Page\Module\Entities\Page;
use Default\Page\Module\Entities\PageComponent;
use Default\Page\Module\Enums\PageComponentStatusEnum;
use Default\Page\Module\Enums\PageStatusEnum;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create(PageDictionary::TABLE, function (Blueprint $table): void {
            $this->addFieldId($table);

            $this->addFieldsForNestedset($table);

            $table->string(PageDictionary::FIELD_TITLE)->nullable();
            $table->text(PageDictionary::FIELD_ANNOTATION)->nullable();

            $this->addFieldStatus($table, PageDictionary::FIELD_STATUS, default: PageStatusEnum::default());

            $this->addTimestamps($table);
        });

        Schema::table(PageDictionary::TABLE, static function (Blueprint $table): void {
            $table->foreignIdFor(Page::class, PageDictionary::FIELD_PARENT_ID)
                ->nullable()
                ->after(PageDictionary::FIELD_ID)
                ->constrained(PageDictionary::TABLE, PageDictionary::FIELD_ID)
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
        });

        $this->addTableStatus(Page::class, default: PageStatusEnum::default());

        $this->addTableLog(Page::class);

        // ---

        Schema::create(PageComponentDictionary::TABLE, function (Blueprint $table): void {
            $this->addFieldId($table);

            $this->addFieldsForNestedset($table);

            $table->foreignIdFor(Page::class, PageDictionary::FIELD_RELATION_ID)
                ->nullable()
                ->after(PageDictionary::FIELD_ID)
                ->constrained(PageDictionary::TABLE, PageDictionary::FIELD_ID)
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->uuid(ComponentDictionary::FIELD_RELATION_ID)->nullable();

            $table->smallInteger(PageComponentDictionary::FIELD_TYPE);

            $table->string(PageComponentDictionary::FIELD_TITLE)->nullable();
            $table->text(PageComponentDictionary::FIELD_ANNOTATION)->nullable();

            $table->boolean(PageComponentDictionary::FIELD_STATIC)->default(false);
            $table->boolean(PageComponentDictionary::FIELD_PROTECTED)->default(false);

            $this->addFieldStatus($table, PageComponentDictionary::FIELD_STATUS, default: PageComponentStatusEnum::default());

            $this->addTimestamps($table);
        });

        Schema::table(PageComponentDictionary::TABLE, static function (Blueprint $table): void {
            $table->foreignIdFor(PageComponent::class, PageComponentDictionary::FIELD_MIRROR_ID)
                ->nullable()
                ->after(PageComponentDictionary::FIELD_ID)
                ->constrained(PageComponentDictionary::TABLE, PageComponentDictionary::FIELD_ID)
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreignIdFor(PageComponent::class, PageComponentDictionary::FIELD_PARENT_ID)
                ->nullable()
                ->after(PageComponentDictionary::FIELD_ID)
                ->constrained(PageComponentDictionary::TABLE, PageComponentDictionary::FIELD_ID)
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
        });

        $this->addTableStatus(PageComponent::class, default: PageComponentStatusEnum::default());

        $this->addTableLog(PageComponent::class);
    }

    public function down(): void
    {
        $this->removeTableLog(PageComponent::class);
        $this->removeTableStatus(PageComponent::class);
        Schema::dropIfExists(PageComponentDictionary::TABLE);

        $this->removeTableLog(Page::class);
        $this->removeTableStatus(Page::class);
        Schema::dropIfExists(PageDictionary::TABLE);
    }
};
