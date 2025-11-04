<?php

declare(strict_types=1);

use App\Dictionaries\ModelDictionary;
use App\Enums\LanguageEnum;
use App\Services\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Project\Default\Module\Dictionaries\ProjectDictionary;
use Project\Default\Module\Entities\Project;
use Project\Default\Module\Enums\ProjectStatusEnum;
use Project\Default\Module\Enums\ProjectTemplateEnum;
use Shop\Basket\Module\Dictionaries\BasketDictionary;
use Shop\Basket\Module\Entities\Basket;
use Shop\Order\Module\Dictionaries\OrderDictionary;
use Shop\Order\Module\Entities\Order;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create(ProjectDictionary::TABLE, function (Blueprint $table): void {
            $this->addFieldId($table);

            $table->string(ProjectDictionary::FIELD_TITLE);
            $table->string(ModelDictionary::FIELD_SLUG, ModelDictionary::FIELD_SLUG_SIZE)->unique();

            $table->string(ProjectDictionary::FIELD_DATABASE)->unique()->nullable();

            $table->string(ProjectDictionary::FIELD_DOMAIN)->unique();
            $table->boolean(ProjectDictionary::FIELD_SSL)->default(false);

            $table->smallInteger(ProjectDictionary::FIELD_TEMPLATE)->default(ProjectTemplateEnum::default());

            $this->addFieldLanguage($table, default: LanguageEnum::default());

            $this->addFieldStatus($table, ProjectDictionary::FIELD_STATUS, default: ProjectStatusEnum::default());

            $this->addTimestamps($table);
        });

        $this->addTableStatus(Project::class, default: ProjectStatusEnum::default());

        $this->addTableLog(Project::class);

        // ---

        Schema::create(ProjectDictionary::RELATIONSHIP_MANY_BASKETS, static function (Blueprint $table): void {
            $table->foreignIdFor(Project::class, ProjectDictionary::FIELD_RELATION_ID)
                ->constrained(ProjectDictionary::TABLE, ProjectDictionary::FIELD_ID)
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreignIdFor(Basket::class, BasketDictionary::FIELD_RELATION_ID)
                ->constrained(BasketDictionary::TABLE, BasketDictionary::FIELD_ID)
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
        });

        Schema::create(ProjectDictionary::RELATIONSHIP_MANY_ORDERS, static function (Blueprint $table): void {
            $table->foreignIdFor(Project::class, ProjectDictionary::FIELD_RELATION_ID)
                ->constrained(ProjectDictionary::TABLE, ProjectDictionary::FIELD_ID)
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreignIdFor(Order::class, OrderDictionary::FIELD_RELATION_ID)
                ->constrained(OrderDictionary::TABLE, OrderDictionary::FIELD_ID)
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(ProjectDictionary::RELATIONSHIP_MANY_ORDERS);
        Schema::dropIfExists(ProjectDictionary::RELATIONSHIP_MANY_BASKETS);

        $this->removeTableLog(Project::class);
        $this->removeTableStatus(Project::class);
        Schema::dropIfExists(ProjectDictionary::TABLE);
    }
};
