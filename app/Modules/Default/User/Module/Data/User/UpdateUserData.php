<?php

declare(strict_types=1);

namespace Default\User\Module\Data\User;

use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *    schema="UpdateUserData",
 *
 *    @OA\Property(property="phone", type="string", nullable=true),
 *    @OA\Property(property="email", type="string", nullable=true),
 *    @OA\Property(property="firstname", type="string", nullable=true),
 *    @OA\Property(property="middlename", type="string", nullable=true),
 *    @OA\Property(property="lastname", type="string", nullable=true),
 * )
 */
final class UpdateUserData extends CreateUserData {}
