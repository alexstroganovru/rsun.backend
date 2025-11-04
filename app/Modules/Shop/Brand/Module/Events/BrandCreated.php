<?php

declare(strict_types=1);

namespace Shop\Brand\Module\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Shop\Brand\Module\Dictionaries\BrandDictionary;
use Shop\Brand\Module\Entities\Brand;
use Shop\Brand\Module\Enums\BrandStatusEnum;

final class BrandCreated
{
    use Dispatchable;
    use SerializesModels;

    public function __construct(Brand $brand)
    {
        $brand->statusList()->create([BrandDictionary::FIELD_STATUS => BrandStatusEnum::default()]);
    }
}
