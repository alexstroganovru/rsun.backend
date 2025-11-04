<?php

declare(strict_types=1);

namespace Project\Default\Module\Data\Order;

use OpenApi\Annotations as OA;
use Project\Default\Module\Data\AbstractData;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\Uuid;

/**
 * @OA\Schema(
 *    schema="GetProjectOrderData",
 *
 *    @OA\Property(property="orderId", type="string", format="uuid"),
 * )
 */
final class GetProjectOrderData extends AbstractData
{
    public function __construct(
        #[Required, Uuid]
        public readonly string $orderId,
    ) {}
}
