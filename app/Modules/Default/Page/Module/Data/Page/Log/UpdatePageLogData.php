<?php

declare(strict_types=1);

namespace Default\Page\Module\Data\Page\Log;

use App\Data\Contracts\LogDataContract;
use Default\Page\Module\Data\AbstractData;
use Default\Page\Module\Data\Page\UpdatePageData;
use OpenApi\Annotations as OA;
use Spatie\LaravelData\Attributes\Validation\Required;

/**
 * @OA\Schema(
 *    schema="UpdatePageLogData",
 *    required={"new_data"},
 *
 *    @OA\Property(property="new_data", ref="#/components/schemas/UpdatePageData"),
 * )
 */
final class UpdatePageLogData extends AbstractData implements LogDataContract
{
    public function __construct(
        #[Required]
        public readonly UpdatePageData $new_data,
    ) {}
}
