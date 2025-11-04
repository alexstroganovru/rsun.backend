<?php

declare(strict_types=1);

namespace Shop\Product\Module\Dictionaries;

use App\Dictionaries\AbstractDictionary;

class ProductCompositeDictionary extends AbstractDictionary
{
    public const string TABLE = 'shop_product_composites';

    // FIELD

    public const string FIELD_QUANTITY = 'quantity';
}
