<?php

declare(strict_types=1);

namespace Default\Component\Module\Data\Banner\Log;

use App\Data\Contracts\LogDataContract;
use Default\Component\Module\Data\AbstractData;
use Default\Component\Module\Enums\Banner\ComponentBannerElementStatusEnum;
use OpenApi\Annotations as OA;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Enum;
use Spatie\LaravelData\Attributes\Validation\Required;

/**
 * @OA\Schema(
 *    schema="ChangeStatusComponentBannerElementLogData",
 *    required={"old_status", "new_status"},
 *
 *    @OA\Property(property="old_status", ref="#/components/schemas/ComponentBannerElementStatusEnum"),
 *    @OA\Property(property="new_status", ref="#/components/schemas/ComponentBannerElementStatusEnum"),
 * )
 */
final class ChangeStatusComponentBannerElementLogData extends AbstractData implements LogDataContract
{
    public function __construct(
        #[Required, Enum(ComponentBannerElementStatusEnum::class)]
        public readonly ComponentBannerElementStatusEnum $old_status,
        #[Required, Enum(ComponentBannerElementStatusEnum::class)]
        public readonly ComponentBannerElementStatusEnum $new_status,
        #[ArrayType]
        public readonly array $data = [],
    ) {}
}
