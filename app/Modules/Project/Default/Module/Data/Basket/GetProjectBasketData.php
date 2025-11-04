<?php

declare(strict_types=1);

namespace Project\Default\Module\Data\Basket;

use OpenApi\Annotations as OA;
use Project\Default\Module\Data\AbstractData;
use Spatie\LaravelData\Attributes\Validation\RequiredUnless;
use Spatie\LaravelData\Attributes\Validation\StringType;
use Spatie\LaravelData\Attributes\Validation\Uuid;

/**
 * @OA\Schema(
 *    schema="GetProjectBasketData",
 *
 *    @OA\Property(property="userId", type="string", nullable=true),
 *    @OA\Property(property="sessionId", type="string", nullable=true),
 *    @OA\Property(property="basketId", type="string", format="uuid", nullable=true),
 * )
 */
final class GetProjectBasketData extends AbstractData
{
    public function __construct(
        #[RequiredUnless('basketId|sessionId'), StringType]
        public readonly ?string $userId = null,

        #[RequiredUnless('basketId|userId'), StringType]
        public readonly ?string $sessionId = null,

        #[RequiredUnless('sessionId|userId'), Uuid]
        public readonly ?string $basketId = null,
    ) {}
}
