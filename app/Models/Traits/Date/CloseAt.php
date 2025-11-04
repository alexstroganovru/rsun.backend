<?php

declare(strict_types=1);

namespace App\Models\Traits\Date;

use App\Dictionaries\ModelDictionary;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;

trait CloseAt
{
    public function initializeCloseAt(): void
    {
        // $this->fillable[] = ModelDictionary::FIELD_CLOSED_AT;
        $this->casts[ModelDictionary::FIELD_CLOSED_AT] = ModelDictionary::DATE_FORMAT;
        $this->hidden[] = ModelDictionary::FIELD_CLOSED_AT;
    }

    public function opened(): bool
    {
        return $this->forceFill([ModelDictionary::FIELD_CLOSED_AT => null])->save();
    }

    public function closed(): bool
    {
        return $this->forceFill([ModelDictionary::FIELD_CLOSED_AT => Carbon::now()])->save();
    }

    public function scopeNotClose(Builder $query): Builder
    {
        return $query->whereNull(ModelDictionary::FIELD_CLOSED_AT);
    }

    protected function isClose(): Attribute
    {
        return Attribute::make(get: fn () => $this->{ModelDictionary::FIELD_CLOSED_AT} !== null);
    }
}
