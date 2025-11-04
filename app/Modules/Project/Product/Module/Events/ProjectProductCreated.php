<?php

declare(strict_types=1);

namespace Project\Product\Module\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Project\Product\Module\Dictionaries\ProjectProductDictionary;
use Project\Product\Module\Entities\ProjectProduct;
use Project\Product\Module\Enums\ProjectProductStatusEnum;

final class ProjectProductCreated
{
    use Dispatchable;
    use SerializesModels;

    public function __construct(ProjectProduct $projectProduct)
    {
        $projectProduct->statusList()->create([
            ProjectProductDictionary::FIELD_STATUS => ProjectProductStatusEnum::default(),
        ]);
    }
}
