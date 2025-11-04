<?php

declare(strict_types=1);

namespace Default\User\Module\Data\User\Log;

use App\Data\Contracts\LogDataContract;
use Default\User\Module\Data\AbstractData;
use Default\User\Module\Data\User\UpdateUserData;
use OpenApi\Annotations as OA;
use Spatie\LaravelData\Attributes\Validation\Required;

/**
 * @OA\Schema(
 *    schema="UpdateUserLogData",
 *    required={"new_data"},
 *
 *    @OA\Property(property="new_data", ref="#/components/schemas/UpdateUserData"),
 * )
 */
final class UpdateUserLogData extends AbstractData implements LogDataContract
{
    public function __construct(
        #[Required]
        public readonly UpdateUserData $new_data,
    ) {}
}
