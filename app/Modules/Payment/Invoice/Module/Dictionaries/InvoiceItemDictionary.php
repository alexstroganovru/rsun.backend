<?php

declare(strict_types=1);

namespace Payment\Invoice\Module\Dictionaries;

use App\Dictionaries\AbstractDictionary;
use App\Dictionaries\ModelDictionary;

class InvoiceItemDictionary extends AbstractDictionary
{
    public const string TABLE = 'payment_invoice_items';

    public const string MORPH_ALIAS = 'invoice_item';

    // FIELD

    public const string FIELD_ID = ModelDictionary::FIELD_ID;

    public const string FIELD_TITLE = ModelDictionary::FIELD_TITLE;

    public const string FIELD_ANNOTATION = 'annotation';

    public const string FIELD_PRICE = ModelDictionary::FIELD_PRICE;

    public const string FIELD_CURRENCY = ModelDictionary::FIELD_CURRENCY;

    public const string FIELD_DISCOUNT = 'discount';

    public const string FIELD_QUANTITY = 'quantity';

    public const string FIELD_APPENDS_AMOUNT = 'amount';

    public const string FIELD_APPENDS_AMOUNT_FLOAT = 'amount_float';

    public const string FIELD_APPENDS_HAS_PRODUCT = 'has_product';
}
