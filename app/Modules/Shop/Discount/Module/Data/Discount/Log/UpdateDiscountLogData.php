<?php

declare(strict_types=1);

namespace Shop\Discount\Module\Data\Discount\Log;

use App\Data\Contracts\LogDataContract;
use OpenApi\Annotations as OA;
use Shop\Discount\Module\Data\AbstractData;
use Shop\Discount\Module\Data\Discount\UpdateDiscountData;
use Spatie\LaravelData\Attributes\Validation\Required;

/**
 * @OA\Schema(
 *    schema="UpdateDiscountLogData",
 *    required={"new_data"},
 *
 *    @OA\Property(property="new_data", ref="#/components/schemas/UpdateDiscountData"),
 * )
 */
final class UpdateDiscountLogData extends AbstractData implements LogDataContract
{
    public function __construct(
        #[Required]
        public readonly UpdateDiscountData $new_data,
    ) {}
}
