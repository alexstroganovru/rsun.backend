<?php

declare(strict_types=1);

namespace App\Models\Traits\User;

use Default\User\Module\Dictionaries\UserDictionary;
use Default\User\Module\Entities\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait HasUser
{
    protected bool $canMassChangeUserId = false;

    public function getUserIdFieldName(): string
    {
        return UserDictionary::FIELD_RELATION_ID;
    }

    public function canMassChangeUserId(): bool
    {
        return $this->canMassChangeUserId;
    }

    public function initializeHasUser(): void
    {
        $this->canMassChangeUserId() &&
        $this->fillable[] = $this->getUserIdFieldName();

        $this->hidden[] = $this->getUserIdFieldName();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, $this->getUserIdFieldName());
    }

    protected static function bootHasUser(): void
    {
        static::saving(static function (self $model): void {
            $fieldName = $model->getUserIdFieldName();

            blank($model->{$fieldName}) && $model->{$fieldName} = auth()->id();
        });
    }
}
