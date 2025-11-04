<?php

declare(strict_types=1);

namespace Default\Component\Module\Data\Multi;

use Default\Component\Module\Data\AbstractData;
use OpenApi\Annotations as OA;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\StringType;

/**
 * @OA\Schema(
 *    schema="CreateComponentMultiData",
 *
 *    @OA\Property(property="template", type="string", nullable=true),
 * )
 */
class CreateComponentMultiData extends AbstractData
{
    public function __construct(
        #[Nullable, StringType]
        public readonly ?string $template = null,
    ) {}
}
