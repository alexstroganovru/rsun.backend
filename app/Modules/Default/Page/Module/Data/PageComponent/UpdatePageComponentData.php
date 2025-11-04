<?php

declare(strict_types=1);

namespace Default\Page\Module\Data\PageComponent;

use Default\Page\Module\Data\AbstractData;
use OpenApi\Annotations as OA;
use Spatie\LaravelData\Attributes\Validation\BooleanType;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\StringType;

/**
 * @OA\Schema(
 *    schema="UpdatePageComponentData",
 *
 *    @OA\Property(property="title", type="string", nullable=true),
 *    @OA\Property(property="annotation", type="string", nullable=true),
 *    @OA\Property(property="static", type="boolean", default=false),
 *    @OA\Property(property="protected", type="boolean", default=false),
 * )
 */
final class UpdatePageComponentData extends AbstractData
{
    public function __construct(
        #[Nullable, StringType]
        public readonly ?string $title = null,
        #[Nullable, StringType]
        public readonly ?string $annotation = null,

        #[BooleanType]
        public readonly ?bool $static = false,
        #[BooleanType]
        public readonly ?bool $protected = false,
    ) {}
}
