<?php

declare(strict_types=1);

use App\Services\Migration;
use Default\Page\Module\Dictionaries\PageDictionary;
use Default\Page\Module\Entities\Page;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Project\Default\Module\Dictionaries\ProjectDictionary;
use Project\Default\Module\Entities\Project;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table(PageDictionary::TABLE, static function (Blueprint $table): void {
            $table->foreignIdFor(Project::class, ProjectDictionary::FIELD_RELATION_ID)
                ->nullable()
                ->after(PageDictionary::FIELD_ID)
                ->constrained(ProjectDictionary::TABLE, ProjectDictionary::FIELD_ID)
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
        });

        Schema::table(ProjectDictionary::TABLE, static function (Blueprint $table): void {
            $table->foreignIdFor(Page::class, ProjectDictionary::FIELD_INDEX_PAGE_ID)
                ->nullable()
                ->after(ProjectDictionary::FIELD_DATABASE)
                ->constrained(PageDictionary::TABLE, PageDictionary::FIELD_ID)
                ->nullOnDelete();

            $table->foreignIdFor(Page::class, ProjectDictionary::FIELD_ERROR_PAGE_ID)
                ->nullable()
                ->after(ProjectDictionary::FIELD_DATABASE)
                ->constrained(PageDictionary::TABLE, PageDictionary::FIELD_ID)
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table(PageDictionary::TABLE, static function (Blueprint $table): void {
            $table->removeColumn(ProjectDictionary::FIELD_RELATION_ID);
        });

        Schema::table(ProjectDictionary::TABLE, static function (Blueprint $table): void {
            $table->removeColumn(ProjectDictionary::FIELD_INDEX_PAGE_ID);
            $table->removeColumn(ProjectDictionary::FIELD_ERROR_PAGE_ID);
        });
    }
};
