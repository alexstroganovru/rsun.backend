<?php

declare(strict_types=1);

namespace Shop\Category\Module\Data\Category\Log;

use App\Data\Contracts\LogDataContract;
use OpenApi\Annotations as OA;
use Shop\Category\Module\Data\Category\UpdateCategoryData;
use Shop\Category\Module\Data\AbstractData;
use Spatie\LaravelData\Attributes\Validation\Required;

/**
 * @OA\Schema(
 *    schema="UpdateCategoryLogData",
 *    required={"new_data"},
 *
 *    @OA\Property(property="new_data", ref="#/components/schemas/UpdateCategoryData"),
 * )
 */
final class UpdateCategoryLogData extends AbstractData implements LogDataContract
{
    public function __construct(
        #[Required]
        public readonly UpdateCategoryData $new_data,
    ) {}
}
