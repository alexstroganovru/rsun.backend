<?php

declare(strict_types=1);

namespace Warehouse\Default\Module\Data\Warehouse;

use OpenApi\Annotations as OA;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;
use Warehouse\Default\Module\Data\AbstractData;

/**
 * @OA\Schema(
 *    schema="CreateWarehouseData",
 *    required={"title"},
 *
 *    @OA\Property(property="title", type="string"),
 * )
 */
class CreateWarehouseData extends AbstractData
{
    public function __construct(
        #[Required, StringType]
        public readonly string $title,
    ) {}
}
