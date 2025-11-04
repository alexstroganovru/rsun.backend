<?php

declare(strict_types=1);

namespace Shop\Discount\Module\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Shop\Discount\Module\Dictionaries\DiscountDictionary;
use Shop\Discount\Module\Entities\Discount;
use Shop\Discount\Module\Enums\DiscountStatusEnum;

final class DiscountCreated
{
    use Dispatchable;
    use SerializesModels;

    public function __construct(Discount $discount)
    {
        $discount->statusList()->create([DiscountDictionary::FIELD_STATUS => DiscountStatusEnum::default()]);
    }
}
