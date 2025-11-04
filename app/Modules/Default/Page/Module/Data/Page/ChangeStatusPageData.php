<?php

declare(strict_types=1);

namespace Default\Page\Module\Data\Page;

use Default\Page\Module\Data\AbstractData;
use Default\Page\Module\Enums\PageStatusEnum;
use OpenApi\Annotations as OA;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Enum;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;

/**
 * @OA\Schema(
 *    schema="ChangeStatusPageData",
 *    required={"status"},
 *
 *    @OA\Property(property="status", ref="#/components/schemas/PageStatusEnum"),
 *    @OA\Property(property="notes", type="string", nullable=true),
 *    @OA\Property(property="data", type="array"),
 * )
 */
final class ChangeStatusPageData extends AbstractData
{
    public function __construct(
        #[Required, Enum(PageStatusEnum::class)]
        public readonly PageStatusEnum $status,

        #[Nullable, StringType]
        public readonly ?string $notes = null,
        #[ArrayType]
        public readonly array $data = [],
    ) {}
}
