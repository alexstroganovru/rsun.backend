<?php

declare(strict_types=1);

namespace Default\Page\Module\Data\PageComponent\Log;

use App\Data\Contracts\LogDataContract;
use Default\Page\Module\Data\AbstractData;
use Default\Page\Module\Data\PageComponent\UpdatePageComponentData;
use OpenApi\Annotations as OA;
use Spatie\LaravelData\Attributes\Validation\Required;

/**
 * @OA\Schema(
 *    schema="UpdatePageComponentLogData",
 *    required={"new_data"},
 *
 *    @OA\Property(property="new_data", ref="#/components/schemas/UpdatePageComponentData"),
 * )
 */
final class UpdatePageComponentLogData extends AbstractData implements LogDataContract
{
    public function __construct(
        #[Required]
        public readonly UpdatePageComponentData $new_data,
    ) {}
}
