<?php

declare(strict_types=1);

namespace Default\Component\Module\Data\Category\Log;

use App\Data\Contracts\LogDataContract;
use Default\Component\Module\Data\Category\UpdateComponentCategoryData;
use Default\Component\Module\Data\AbstractData;
use OpenApi\Annotations as OA;
use Spatie\LaravelData\Attributes\Validation\Required;

/**
 * @OA\Schema(
 *    schema="UpdateComponentCategoryLogData",
 *    required={"new_data"},
 *
 *    @OA\Property(property="new_data", ref="#/components/schemas/UpdateComponentCategoryData"),
 * )
 */
final class UpdateComponentCategoryLogData extends AbstractData implements LogDataContract
{
    public function __construct(
        #[Required]
        public readonly UpdateComponentCategoryData $new_data,
    ) {}
}
