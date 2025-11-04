<?php

declare(strict_types=1);

namespace Project\Menu\Module\Data\ProjectMenu;

use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *    schema="UpdateProjectMenuData",
 *    required={"title"},
 *
 *    @OA\Property(property="title", type="string"),
 *    @OA\Property(property="annotation", type="string", nullable=true),
 *    @OA\Property(property="slug", type="string", nullable=true),
 * )
 */
final class UpdateProjectMenuData extends CreateProjectMenuData {}
