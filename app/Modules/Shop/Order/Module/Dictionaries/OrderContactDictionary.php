<?php

declare(strict_types=1);

namespace Shop\Order\Module\Dictionaries;

use App\Dictionaries\AbstractDictionary;
use App\Dictionaries\ModelDictionary;

class OrderContactDictionary extends AbstractDictionary
{
    public const string TABLE = 'shop_order_contact';

    public const string MORPH_ALIAS = 'order_contact';

    // FIELD

    public const string FIELD_ID = ModelDictionary::FIELD_ID;

    public const string FIELD_PHONE = 'phone';

    public const string FIELD_EMAIL = 'email';

    public const string FIELD_FIRSTNAME = 'firstname';

    public const string FIELD_LASTNAME = 'lastname';

    // RELATIONSHIP

    public const string RELATIONSHIP_SELF = 'contact';
}
