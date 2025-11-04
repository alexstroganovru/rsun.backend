<?php

declare(strict_types=1);

namespace Shop\Order\Module\Entities;

use App\Dictionaries\ModelDictionary;
use App\Models\Traits\Date\DeleteAt;
use App\Models\Traits\HasAlias;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Shop\Order\database\factories\OrderContactFactory;
use Shop\Order\Module\Dictionaries\OrderContactDictionary;
use Shop\Order\Module\Dictionaries\OrderDictionary;

/**
 * @mixin IdeHelperOrderContact
 */
class OrderContact extends AbstractEntity
{
    use DeleteAt;
    use HasAlias;
    use HasFactory;

    public const string MORPH_ALIAS = OrderContactDictionary::MORPH_ALIAS;

    protected $table = OrderContactDictionary::TABLE;

    protected $fillable = [
        OrderContactDictionary::FIELD_PHONE,
        OrderContactDictionary::FIELD_EMAIL,

        OrderContactDictionary::FIELD_FIRSTNAME,
        OrderContactDictionary::FIELD_LASTNAME,

        ModelDictionary::FIELD_DATA,
    ];

    protected $guarded = [
        OrderContactDictionary::FIELD_ID,
        OrderDictionary::FIELD_RELATION_ID,
    ];

    protected $hidden = [
        OrderContactDictionary::FIELD_ID,

        ModelDictionary::FIELD_CREATED_AT,
        OrderDictionary::FIELD_RELATION_ID,
    ];

    protected function casts(): array
    {
        return [
            ...parent::casts(),
            ModelDictionary::FIELD_DATA => 'array',
        ];
    }

    protected static function newFactory(): OrderContactFactory
    {
        return OrderContactFactory::new();
    }
}
