<?php

declare(strict_types=1);

namespace Shop\Product\Module\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Shop\Product\Module\Dictionaries\ProductSpecificationDictionary;
use Shop\Product\Module\Entities\Specification\ProductSpecification;
use Shop\Product\Module\Enums\Specification\ProductSpecificationStatusEnum;

final class ProductSpecificationCreated
{
    use Dispatchable;
    use SerializesModels;

    public function __construct(ProductSpecification $productSpecification)
    {
        $productSpecification->statusList()
            ->create([ProductSpecificationDictionary::FIELD_STATUS => ProductSpecificationStatusEnum::default()]);
    }
}
