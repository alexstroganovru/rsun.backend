<?php

declare(strict_types=1);

namespace Shop\Coupon\Module\Services;

use Shop\Coupon\Module\Actions\CalculateTotalAppliedCouponAction;
use Shop\Coupon\Module\Actions\ChangeStatusCouponAction;
use Shop\Coupon\Module\Actions\DeleteCouponAction;
use Shop\Coupon\Module\Actions\UpdateCouponAction;
use Shop\Coupon\Module\Data\Coupon\ChangeStatusCouponData;
use Shop\Coupon\Module\Data\Coupon\UpdateCouponData;
use Shop\Coupon\Module\Entities\Coupon;
use Shop\Coupon\Module\Repositories\Contracts\CouponRepositoryContract;
use Shop\Coupon\Module\Services\Contracts\CouponServiceContract;

final class CouponService extends AbstractService implements CouponServiceContract
{
    private Coupon $coupon;

    public function __construct(
        Coupon $coupon,
        private readonly CouponRepositoryContract $repository,
    ) {
        $this->set($coupon);
    }

    public function get(): Coupon
    {
        return $this->coupon;
    }

    public function set(Coupon $coupon): self
    {
        $this->coupon = $this->repository->load($coupon);

        return $this;
    }

    public function refresh(): self
    {
        $this->coupon = $this->repository->fresh($this->coupon);

        return $this;
    }

    public function update(UpdateCouponData $data, bool $refresh = false): self
    {
        (new UpdateCouponAction($this->coupon, $data))->handle();

        return $refresh ? $this->refresh() : $this;
    }

    public function delete(): void
    {
        (new DeleteCouponAction($this->coupon))->handle();
    }

    public function changeStatus(ChangeStatusCouponData $data, bool $refresh = false): self
    {
        (new ChangeStatusCouponAction($this->coupon, $data))->handle();

        return $refresh ? $this->refresh() : $this;
    }

    public function calculateTotalApplied(mixed ...$args): int
    {
        return (new CalculateTotalAppliedCouponAction($this->coupon))->handle(func_get_args());
    }
}
