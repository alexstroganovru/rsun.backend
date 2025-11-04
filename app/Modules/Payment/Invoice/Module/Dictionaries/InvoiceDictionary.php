<?php

declare(strict_types=1);

namespace Payment\Invoice\Module\Dictionaries;

use App\Dictionaries\AbstractDictionary;
use App\Dictionaries\ModelDictionary;

class InvoiceDictionary extends AbstractDictionary
{
    public const string TABLE = 'payment_invoices';

    public const string TABLE_STATUS = 'payment_invoice_statuses';

    public const string TABLE_LOG = 'payment_invoice_logs';

    public const string MORPH_ALIAS = 'invoice';

    // FIELD

    public const string FIELD_ID = ModelDictionary::FIELD_ID;

    public const string FIELD_RELATION_ID = 'invoice_id';

    public const string FIELD_TYPE = 'type';

    public const string FIELD_TITLE = ModelDictionary::FIELD_TITLE;

    public const string FIELD_DESCRIPTION = 'description';

    public const string FIELD_APPENDS_AMOUNT = 'amount';

    public const string FIELD_APPENDS_AMOUNT_FLOAT = 'amount_float';

    public const string FIELD_STATUS = ModelDictionary::FIELD_STATUS;

    // RELATIONSHIP

    public const string RELATIONSHIP_SELF = self::MORPH_ALIAS;

    public const string RELATIONSHIP_SELF_LIST = 'invoiceList';

    public const string RELATIONSHIP_ITEM_LIST = 'itemList';
}
