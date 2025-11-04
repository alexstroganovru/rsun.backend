<?php

declare(strict_types=1);

namespace Default\Component\Module\Data\Text;

use Default\Component\Module\Data\AbstractData;
use OpenApi\Annotations as OA;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\StringType;

/**
 * @OA\Schema(
 *    schema="CreateComponentTextData",
 *
 *    @OA\Property(property="title", type="string", nullable=true),
 *    @OA\Property(property="text", type="string", nullable=true),
 *    @OA\Property(property="template", type="string", nullable=true),
 * )
 */
class CreateComponentTextData extends AbstractData
{
    public function __construct(
        #[Nullable, StringType]
        public readonly ?string $title = null,
        #[Nullable, StringType]
        public readonly ?string $text = null,

        #[Nullable, StringType]
        public readonly ?string $template = null,
    ) {}
}
