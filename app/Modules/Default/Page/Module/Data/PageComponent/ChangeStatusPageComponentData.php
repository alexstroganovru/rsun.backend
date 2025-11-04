<?php

declare(strict_types=1);

namespace Default\Page\Module\Data\PageComponent;

use Default\Page\Module\Data\AbstractData;
use Default\Page\Module\Enums\PageComponentStatusEnum;
use OpenApi\Annotations as OA;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Enum;
use Spatie\LaravelData\Attributes\Validation\StringType;

/**
 * @OA\Schema(
 *    schema="ChangeStatusPageComponentData",
 *    required={"status"},
 *
 *    @OA\Property(property="status", ref="#/components/schemas/PageComponentStatusEnum"),
 *    @OA\Property(property="notes", type="string", nullable=true),
 *    @OA\Property(property="data", type="array"),
 * )
 */
final class ChangeStatusPageComponentData extends AbstractData
{
    public function __construct(
        #[Enum(PageComponentStatusEnum::class)]
        public readonly PageComponentStatusEnum $status,

        #[StringType]
        public readonly ?string $notes = null,
        #[ArrayType]
        public readonly array $data = [],
    ) {}
}
