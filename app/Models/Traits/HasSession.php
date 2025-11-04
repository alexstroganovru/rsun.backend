<?php

declare(strict_types=1);

namespace App\Models\Traits;

use App\Dictionaries\ModelDictionary;

trait HasSession
{
    protected bool $canMassChangeSessionId = false;

    public function canMassChangeSessionId(): bool
    {
        return $this->canMassChangeSessionId;
    }

    public function getSessionIdFieldName(): string
    {
        return ModelDictionary::FIELD_SESSION_ID;
    }

    public function initializeHasSession(): void
    {
        $this->canMassChangeSessionId() &&
        $this->fillable[] = $this->getSessionIdFieldName();

        $this->guarded[] = $this->getSessionIdFieldName();

        $this->hidden[] = $this->getSessionIdFieldName();
    }

    protected static function bootHasSession(): void
    {
        static::saving(static function (self $model): void {
            $fieldName = $model->getSessionIdFieldName();

            blank($model->{$fieldName}) && $model->{$fieldName} = session()?->getId();
        });
    }
}
