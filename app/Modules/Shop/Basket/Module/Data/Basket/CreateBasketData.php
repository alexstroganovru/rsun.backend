<?php

declare(strict_types=1);

namespace Shop\Basket\Module\Data\Basket;

use OpenApi\Annotations as OA;
use Shop\Basket\Module\Data\AbstractData;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;

/**
 * @OA\Schema(
 *    schema="CreateBasketData",
 *    required={"sessionId"},
 *
 *    @OA\Property(property="sessionId", type="string"),
 * )
 */
final class CreateBasketData extends AbstractData
{
    public function __construct(
        #[Required, StringType]
        public readonly string $sessionId,
    ) {}
}
