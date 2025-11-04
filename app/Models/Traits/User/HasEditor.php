<?php

declare(strict_types=1);

namespace App\Models\Traits\User;

use App\Dictionaries\ModelDictionary;
use Default\User\Module\Entities\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait HasEditor
{
    public function getEditorIdFieldName(): string
    {
        return ModelDictionary::FIELD_EDITOR_ID;
    }

    public function initializeHasUser(): void
    {
        $this->hidden[] = $this->getEditorIdFieldName();
    }

    public function editor(): BelongsTo
    {
        return $this->belongsTo(User::class, $this->getEditorIdFieldName());
    }

    protected static function bootHasUser(): void
    {
        static::saving(static function (self $model): void {
            $model->{$model->getEditorIdFieldName()} = auth()->id();
        });
    }
}
