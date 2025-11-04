<?php

declare(strict_types=1);

namespace Shop\Brand\Module\Data\Brand;

use OpenApi\Annotations as OA;
use Shop\Brand\Module\Data\AbstractData;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;

/**
 * @OA\Schema(
 *    schema="CreateBrandData",
 *    required={"title"},
 *
 *    @OA\Property(property="title", type="string"),
 * )
 */
class CreateBrandData extends AbstractData
{
    public function __construct(
        #[Required, StringType]
        public readonly string $title,
    ) {}
}
