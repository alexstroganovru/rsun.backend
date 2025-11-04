<?php

declare(strict_types=1);

namespace Shop\Order\Module\Dictionaries;

use App\Dictionaries\AbstractDictionary;

class OrderInvoiceDictionary extends AbstractDictionary
{
    public const string TABLE = 'shop_order_invoices';

    // RELATIONSHIP

    public const string RELATIONSHIP_SELF_LIST = 'invoiceList';
}
