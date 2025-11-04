<?php

declare(strict_types=1);

namespace Shop\Category\Module\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Shop\Category\Module\Dictionaries\CategoryDictionary;
use Shop\Category\Module\Entities\Category;
use Shop\Category\Module\Enums\CategoryStatusEnum;

final class CategoryCreated
{
    use Dispatchable;
    use SerializesModels;

    public function __construct(Category $category)
    {
        $category->statusList()->create([CategoryDictionary::FIELD_STATUS => CategoryStatusEnum::default()]);
    }
}
