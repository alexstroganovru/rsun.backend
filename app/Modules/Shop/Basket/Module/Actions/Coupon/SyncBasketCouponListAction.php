<?php

declare(strict_types=1);

namespace Shop\Basket\Module\Actions\Coupon;

use Shop\Basket\Module\Data\BasketCoupon\CancelBasketCouponData;
use Shop\Basket\Module\Data\BasketCoupon\UpdateBasketCouponData;
use Shop\Basket\Module\Entities\BasketCoupon;
use Shop\Basket\Module\Exceptions\Rule\Basket\BasketDisableChange;
use Shop\Basket\Module\Exceptions\Rule\Basket\BasketIsEmpty;
use Shop\Coupon\Module\Enums\CouponTypeEnum;
use Shop\Coupon\Module\Exceptions\Rule\Coupon\CouponExpired;
use Shop\Coupon\Module\Exceptions\Rule\Coupon\CouponLimitHasEnded;
use Shop\Coupon\Module\Exceptions\Rule\Coupon\CouponNotStarted;
use Shop\Coupon\Module\Services\CouponManager;

final class SyncBasketCouponListAction extends AbstractBasketCouponAction
{
    private bool $change = false;

    public function handle(): bool
    {
        if ($this->basket->couponList->isEmpty()) {
            return $this->change;
        }

        try {
            $this->validate();

            $this->processCouponList();
        } catch (BasketIsEmpty) {
            $this->clearCouponList();
        } catch (BasketDisableChange) {
            // ---
        }

        return $this->change;
    }

    private function clearCouponList(): void
    {
        (new ClearBasketCouponListAction($this->basket))->handle();

        $this->change = true;
    }

    private function processCouponList(): void
    {
        $this->basket->couponList
            ->each(function (BasketCoupon $basketCoupon): void {
                try {
                    $this->syncBasketCoupon($basketCoupon);
                } catch (CouponLimitHasEnded|CouponNotStarted|CouponExpired) {
                    $this->cancelBasketCoupon($basketCoupon);
                }
            });
    }

    private function syncBasketCoupon(BasketCoupon $basketCoupon): void
    {
        $service = CouponManager::service($basketCoupon->coupon);

        $appliedValue = match ($basketCoupon->coupon->type) {
            CouponTypeEnum::PERCENTAGE => $service->calculateTotalApplied($this->basket->amounts->products),
            default => $service->calculateTotalApplied(),
        };

        if ($basketCoupon->applied_value === $appliedValue) {
            return;
        }

        $data = UpdateBasketCouponData::from(['title' => $basketCoupon->coupon->title, 'appliedValue' => $appliedValue]);
        (new UpdateBasketCouponAction($this->basket, $basketCoupon, $data))->handle();

        $this->change = true;
    }

    private function cancelBasketCoupon(BasketCoupon $basketCoupon): void
    {
        $data = CancelBasketCouponData::fromEntity($basketCoupon->coupon);
        (new CancelBasketCouponAction($this->basket, $data))->handle();

        $this->change = true;
    }
}
