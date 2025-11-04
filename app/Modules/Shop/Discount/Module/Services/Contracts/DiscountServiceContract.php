<?php

declare(strict_types=1);

namespace Shop\Discount\Module\Services\Contracts;

use Shop\Discount\Module\Data\Discount\ChangeStatusDiscountData;
use Shop\Discount\Module\Data\Discount\UpdateDiscountData;
use Shop\Discount\Module\Entities\Discount;

interface DiscountServiceContract
{
    public function get(): Discount;

    public function set(Discount $discount): self;

    public function refresh(): self;

    public function update(UpdateDiscountData $data, bool $refresh = false): self;

    public function delete(): void;

    public function changeStatus(ChangeStatusDiscountData $data, bool $refresh = false): self;

    public function calculateTotalApplied(mixed ...$args): int;
}
