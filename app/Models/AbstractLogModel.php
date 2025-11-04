<?php

declare(strict_types=1);

namespace App\Models;

use App\Data\Contracts\LogDataContract;
use App\Dictionaries\ModelDictionary;
use App\Enums\Contracts\LogTypeContract;
use App\Models\Traits\Date\CreatedAt;
use App\Models\Traits\HasSession;
use App\Models\Traits\User\HasEditor;
use Illuminate\Database\Eloquent\Casts\Attribute;

/**
 * @property LogTypeContract $type
 * @property array|LogDataContract $data
 */
 abstract class AbstractLogModel extends AbstractModel
{
    use CreatedAt;
    use HasEditor;
    use HasSession;

    protected $fillable = [ModelDictionary::FIELD_LOG_TYPE, ModelDictionary::FIELD_DATA];

    public function data(): Attribute
    {
        return new Attribute(
            get: fn ($attribute) => $this->getAttribute(ModelDictionary::FIELD_LOG_TYPE)->getData(
                ! empty($attribute) ? json_decode($attribute, true, 512, JSON_THROW_ON_ERROR) : []
            ),
            /*
            set: static fn ($attribute) => $attribute instanceof LogDataContract ?
                $attribute->toJson() : json_encode((is_array($attribute) ? $attribute : []), JSON_THROW_ON_ERROR)
            */
        );
    }

    // abstract public function model(): BelongsTo;

    protected function casts(): array
    {
        return [
            ModelDictionary::FIELD_LOG_TYPE => LogTypeContract::class,
            ModelDictionary::FIELD_DATA => 'array',
        ];
    }
}
