<?php

declare(strict_types=1);

namespace Shop\Product\Module\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Shop\Product\Module\Dictionaries\ProductDictionary;
use Shop\Product\Module\Entities\Product;
use Shop\Product\Module\Enums\ProductStatusEnum;

final class ProductCreated
{
    use Dispatchable;
    use SerializesModels;

    public function __construct(Product $product)
    {
        $product->statusList()->create([ProductDictionary::FIELD_STATUS => ProductStatusEnum::default()]);
    }
}
