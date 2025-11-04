<?php

declare(strict_types=1);

namespace App\Models;

use App\Dictionaries\ModelDictionary;
use App\Enums\Contracts\StatusTypeContract;
use App\Models\Traits\Date\CreatedAt;
use App\Models\Traits\User\HasEditor;

/**
 * @property StatusTypeContract $status
 * @property string $notes
 */
abstract class AbstractStatusModel extends AbstractModel
{
    use CreatedAt;
    use HasEditor;

    public const string FIELD_STATUS = ModelDictionary::FIELD_STATUS; // FIXME:DELETE Удалить если не используется

    protected $fillable = [
        ModelDictionary::FIELD_STATUS,
        ModelDictionary::FIELD_STATUS_NOTES,
    ];

    // abstract public function model(): BelongsTo;

    protected function casts(): array
    {
        return [ModelDictionary::FIELD_STATUS => StatusTypeContract::class];
    }
}
