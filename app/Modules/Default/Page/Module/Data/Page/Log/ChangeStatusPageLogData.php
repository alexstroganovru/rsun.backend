<?php

declare(strict_types=1);

namespace Default\Page\Module\Data\Page\Log;

use App\Data\Contracts\LogDataContract;
use Default\Page\Module\Data\AbstractData;
use Default\Page\Module\Enums\PageStatusEnum;
use OpenApi\Annotations as OA;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Enum;
use Spatie\LaravelData\Attributes\Validation\Required;

/**
 * @OA\Schema(
 *    schema="ChangeStatusPageLogData",
 *    required={"old_status", "new_status"},
 *
 *    @OA\Property(property="old_status", ref="#/components/schemas/PageStatusEnum"),
 *    @OA\Property(property="new_status", ref="#/components/schemas/PageStatusEnum"),
 * )
 */
final class ChangeStatusPageLogData extends AbstractData implements LogDataContract
{
    public function __construct(
        #[Required, Enum(PageStatusEnum::class)]
        public readonly PageStatusEnum $old_status,
        #[Required, Enum(PageStatusEnum::class)]
        public readonly PageStatusEnum $new_status,
        #[ArrayType]
        public readonly array $data = [],
    ) {}
}
