<?php

declare(strict_types=1);

namespace Shop\Order\Module\Data\OrderProduct;

use OpenApi\Annotations as OA;
use Shop\Order\Module\Data\AbstractData;
use Shop\Order\Module\Entities\OrderProduct;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\Uuid;

/**
 * @OA\Schema(
 *    schema="DeleteOrderBlankProductData",
 *    required={"id"},
 *
 *    @OA\Property(property="id", type="string", format="uuid"),
 * )
 */
final class DeleteOrderBlankProductData extends AbstractData
{
    public function __construct(
        #[Required, Uuid]
        public readonly string $id,
    ) {}

    public static function fromEntity(OrderProduct $orderProduct): self
    {
        return self::from([
            'id' => $orderProduct->getKey(),
        ]);
    }
}
