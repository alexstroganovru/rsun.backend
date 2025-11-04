<?php

declare(strict_types=1);

namespace Default\Page\Module\Data\Page;

use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *    schema="UpdatePageData",
 *    required={"title"},
 *
 *    @OA\Property(property="title", type="string"),
 *    @OA\Property(property="annotation", type="string", nullable=true),
 *    @OA\Property(property="parent_id", type="string", format="uuid", nullable=true),
 *    @OA\Property(property="seo", ref="#/components/schemas/SeoData", nullable=true),
 *    @OA\Property(property="slug", type="string", nullable=true),
 * )
 */
final class UpdatePageData extends CreatePageData {}
