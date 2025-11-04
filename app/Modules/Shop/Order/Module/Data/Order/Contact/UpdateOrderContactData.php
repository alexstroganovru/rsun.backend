<?php

declare(strict_types=1);

namespace Shop\Order\Module\Data\Order\Contact;

use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *    schema="UpdateOrderContactData",
 *
 *    @OA\Property(property="phone", type="string", nullable=true),
 *    @OA\Property(property="email", type="string", nullable=true),
 *    @OA\Property(property="firstname", type="string", nullable=true),
 *    @OA\Property(property="lastname", type="string", nullable=true),
 *    @OA\Property(property="data", nullable=true),
 * )
 */
final class UpdateOrderContactData extends CreateOrderContactData {}
