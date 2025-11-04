<?php

declare(strict_types=1);

namespace App\Models\Traits\Date;

use App\Dictionaries\ModelDictionary;
use Illuminate\Database\Eloquent\SoftDeletes;

trait DeleteAt
{
    use SoftDeletes;

    public function initializeDeleteAt(): void
    {
        $this->hidden[] = ModelDictionary::FIELD_DELETED_AT;
        $this->casts[ModelDictionary::FIELD_DELETED_AT] = ModelDictionary::DATE_FORMAT;
    }
}
