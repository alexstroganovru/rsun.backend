<?php

declare(strict_types=1);

namespace Default\Component\Module\Data\Subpage;

use Default\Component\Module\Data\AbstractData;
use OpenApi\Annotations as OA;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\StringType;

/**
 * @OA\Schema(
 *    schema="CreateComponentSubpageData",
 *
 *    @OA\Property(property="template", type="string", nullable=true),
 * )
 */
class CreateComponentSubpageData extends AbstractData
{
    public function __construct(
        #[Nullable, StringType]
        public readonly ?string $template = null,
    ) {}
}
