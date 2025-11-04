<?php

declare(strict_types=1);

namespace Default\Page\Module\Data\PageComponent\Log;

use App\Data\Contracts\LogDataContract;
use Default\Page\Module\Data\AbstractData;
use Default\Page\Module\Enums\PageComponentStatusEnum;
use OpenApi\Annotations as OA;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Enum;
use Spatie\LaravelData\Attributes\Validation\Required;

/**
 * @OA\Schema(
 *    schema="ChangeStatusPageComponentLogData",
 *    required={"old_status", "new_status"},
 *
 *    @OA\Property(property="old_status", ref="#/components/schemas/PageComponentStatusEnum"),
 *    @OA\Property(property="new_status", ref="#/components/schemas/PageComponentStatusEnum"),
 * )
 */
final class ChangeStatusPageComponentLogData extends AbstractData implements LogDataContract
{
    public function __construct(
        #[Required, Enum(PageComponentStatusEnum::class)]
        public readonly PageComponentStatusEnum $old_status,
        #[Required, Enum(PageComponentStatusEnum::class)]
        public readonly PageComponentStatusEnum $new_status,
        #[ArrayType]
        public readonly array $data = [],
    ) {}
}
