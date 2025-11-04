<?php

declare(strict_types=1);

namespace Project\Menu\Module\Data\ProjectMenu;

use OpenApi\Annotations as OA;
use Project\Menu\Module\Data\AbstractData;
use Spatie\LaravelData\Attributes\Validation\RequiredUnless;
use Spatie\LaravelData\Attributes\Validation\StringType;
use Spatie\LaravelData\Attributes\Validation\Uuid;

/**
 * @OA\Schema(
 *    schema="GetProjectMenuData",
 *
 *    @OA\Property(property="slug", type="string", nullable=true),
 *    @OA\Property(property="menuId", type="string", format="uuid", nullable=true),
 * )
 */
final class GetProjectMenuData extends AbstractData
{
    public function __construct(
        #[RequiredUnless('menuId'), StringType]
        public readonly ?string $slug = null,

        #[RequiredUnless('slug'), Uuid]
        public readonly ?string $menuId = null,
    ) {}
}
