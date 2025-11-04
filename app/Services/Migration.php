<?php

declare(strict_types=1);

namespace App\Services;

use App\Dictionaries\ModelDictionary;
use App\Enums\Contracts\LogTypeContract;
use App\Enums\Contracts\StatusTypeContract;
use App\Enums\CurrencyEnum;
use App\Enums\LanguageEnum;
use App\Models\AbstractModel;
use Default\User\Module\Entities\User;
use Illuminate\Database\Eloquent\Model as BaseModel;
use Illuminate\Database\Migrations\Migration as BaseMigration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Kalnoy\Nestedset\NestedSet;

class Migration extends BaseMigration
{
    protected function addFieldId(Blueprint $table, string $type = 'uuid'): void
    {
        'uuid' === $type ? $table->uuid()->primary() : $table->id();
    }

    protected function addFieldsForNestedset(
        Blueprint $table,

        string $leftField = NestedSet::LFT,
        string $rightField = NestedSet::RGT
    ): void {
        $table->unsignedInteger($leftField);
        $table->unsignedInteger($rightField);
    }

    protected function addFieldStatus(
        Blueprint $table,

        string $field = ModelDictionary::FIELD_STATUS,
        ?StatusTypeContract $default = null
    ): void {
        null === $default ? $table->smallInteger($field) : $table->smallInteger($field)->default($default->value);
    }

    /** @param  class-string<AbstractModel>  $model */
    protected function addTableStatus(string $model, ?StatusTypeContract $default = null): void
    {
        $modelClass = (new $model());

        Schema::create(
            $this->generateTableNameForStatus($modelClass),
            function (Blueprint $table) use ($model, $default, $modelClass): void {
                $this->addFieldId($table);

                $table->foreignIdFor($model, ($modelClass->getAlias() ?? class_basename($modelClass)).'_id')
                    ->nullable()
                    ->constrained($modelClass->getTable(), $modelClass->getKeyName())
                    ->cascadeOnDelete();

                $userClass = new User();
                $table->foreignIdFor(User::class, ModelDictionary::FIELD_EDITOR_ID)
                    ->nullable()
                    ->constrained($userClass->getTable(), $userClass->getKeyName())
                    ->nullOnDelete();

                $this->addFieldStatus($table, default: $default);

                $table->text(ModelDictionary::FIELD_STATUS_NOTES)->nullable();

                $this->addTimestamps($table, updatedAt: false, deletedAt: false);
            }
        );
    }

    /** @param  class-string<AbstractModel>  $model */
    protected function removeTableStatus(string $model): void
    {
        Schema::dropIfExists($this->generateTableNameForStatus(new $model()));
    }

    protected function addFieldLog(
        Blueprint $table,

        string $field = ModelDictionary::FIELD_LOG_TYPE,
        ?LogTypeContract $default = null
    ): void {
        null === $default ? $table->smallInteger($field) : $table->smallInteger($field)->default($default->value);
    }

    /** @param  class-string<AbstractModel>  $model */
    protected function addTableLog(string $model, ?LogTypeContract $default = null): void
    {
        $modelClass = (new $model());

        Schema::create(
            $this->generateTableNameForLog($modelClass),
            function (Blueprint $table) use ($model, $default, $modelClass): void {
                $this->addFieldId($table);

                $table->foreignIdFor($model, ($modelClass->getAlias() ?? class_basename($modelClass)).'_id')
                    ->nullable()
                    ->constrained($modelClass->getTable(), $modelClass->getKeyName())
                    ->cascadeOnDelete();

                $userClass = new User();
                $table->foreignIdFor(User::class, ModelDictionary::FIELD_EDITOR_ID)
                    ->nullable()
                    ->constrained($userClass->getTable(), $userClass->getKeyName())
                    ->nullOnDelete();

                $table->string(ModelDictionary::FIELD_SESSION_ID, length: 64)->nullable();

                $this->addFieldLog($table, default: $default);

                $table->jsonb(ModelDictionary::FIELD_DATA)->nullable();

                $this->addTimestamps($table, updatedAt: false, deletedAt: false);
            }
        );
    }

    /** @param  class-string<AbstractModel>  $model */
    protected function removeTableLog(string $model): void
    {
        Schema::dropIfExists($this->generateTableNameForLog(new $model()));
    }

    protected function addFieldLanguage(
        Blueprint $table,

        string $field = ModelDictionary::FIELD_LANGUAGE,
        LanguageEnum $default = LanguageEnum::RU
    ): void {
        $table->smallInteger($field)->default($default->value);
    }

    protected function addFieldPrice(
        Blueprint $table,

        string $fieldPrice = ModelDictionary::FIELD_PRICE,
        false|string $fieldCurrency = ModelDictionary::FIELD_CURRENCY,
    ): void {
        $table->integer($fieldPrice)->default(0);

        $fieldCurrency !== false &&
        $table->unsignedSmallInteger($fieldCurrency)->default(CurrencyEnum::default()->value);
    }

    protected function addTimestamps(
        Blueprint $table,

        bool $createdAt = true,
        bool $updatedAt = true,
        bool $deletedAt = true,
    ): void {
        $createdAt && $table->timestamp(ModelDictionary::FIELD_CREATED_AT)->useCurrent();
        $updatedAt && $table->timestamp(ModelDictionary::FIELD_UPDATED_AT)->useCurrentOnUpdate();
        $deletedAt && $table->softDeletes(ModelDictionary::FIELD_DELETED_AT);
    }

    private function generateTableNameForStatus(BaseModel $modelClass): string
    {
        return str($modelClass->getTable())->singular().'_statuses';
    }

    private function generateTableNameForLog(BaseModel $modelClass): string
    {
        return str($modelClass->getTable())->singular().'_logs';
    }
}
