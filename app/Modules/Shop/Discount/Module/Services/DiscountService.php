<?php

declare(strict_types=1);

namespace Shop\Discount\Module\Services;

use Shop\Discount\Module\Actions\CalculateTotalAppliedDiscountAction;
use Shop\Discount\Module\Actions\ChangeStatusDiscountAction;
use Shop\Discount\Module\Actions\DeleteDiscountAction;
use Shop\Discount\Module\Actions\UpdateDiscountAction;
use Shop\Discount\Module\Data\Discount\ChangeStatusDiscountData;
use Shop\Discount\Module\Data\Discount\UpdateDiscountData;
use Shop\Discount\Module\Entities\Discount;
use Shop\Discount\Module\Repositories\Contracts\DiscountRepositoryContract;
use Shop\Discount\Module\Services\Contracts\DiscountServiceContract;

final class DiscountService extends AbstractService implements DiscountServiceContract
{
    private Discount $discount;

    public function __construct(
        Discount $discount,
        private readonly DiscountRepositoryContract $repository,
    ) {
        $this->set($discount);
    }

    public function get(): Discount
    {
        return $this->discount;
    }

    public function set(Discount $discount): self
    {
        $this->discount = $this->repository->load($discount);

        return $this;
    }

    public function refresh(): self
    {
        $this->discount = $this->repository->fresh($this->discount);

        return $this;
    }

    public function update(UpdateDiscountData $data, bool $refresh = false): self
    {
        (new UpdateDiscountAction($this->discount, $data))->handle();

        return $refresh ? $this->refresh() : $this;
    }

    public function delete(): void
    {
        (new DeleteDiscountAction($this->discount))->handle();
    }

    public function changeStatus(ChangeStatusDiscountData $data, bool $refresh = false): self
    {
        (new ChangeStatusDiscountAction($this->discount, $data))->handle();

        return $refresh ? $this->refresh() : $this;
    }

    public function calculateTotalApplied(mixed ...$args): int
    {
        return (new CalculateTotalAppliedDiscountAction($this->discount))->handle(func_get_args());
    }
}
