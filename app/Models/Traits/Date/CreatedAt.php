<?php

declare(strict_types=1);

namespace App\Models\Traits\Date;

use App\Dictionaries\ModelDictionary;

trait CreatedAt
{
    public function initializeCreatedAt(): void
    {
        $this->timestamps = false;

        $this->fillable[] = ModelDictionary::FIELD_CREATED_AT;
        $this->casts[ModelDictionary::FIELD_CREATED_AT] = ModelDictionary::DATE_FORMAT;
    }

    protected static function bootCreatedAt(): void
    {
        static::creating(static function ($model): void {
            ! $model->created_at && $model->created_at = $model->freshTimestamp();
        });
    }
}
