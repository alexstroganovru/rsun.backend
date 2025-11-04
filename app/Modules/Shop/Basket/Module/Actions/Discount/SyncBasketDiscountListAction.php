<?php

declare(strict_types=1);

namespace Shop\Basket\Module\Actions\Discount;

use Shop\Basket\Module\Data\BasketDiscount\CancelBasketDiscountData;
use Shop\Basket\Module\Data\BasketDiscount\UpdateBasketDiscountData;
use Shop\Basket\Module\Entities\BasketDiscount;
use Shop\Basket\Module\Exceptions\Rule\Basket\BasketDisableChange;
use Shop\Basket\Module\Exceptions\Rule\Basket\BasketIsEmpty;
use Shop\Discount\Module\Enums\DiscountTypeEnum;
use Shop\Discount\Module\Exceptions\Rule\Discount\DiscountExpired;
use Shop\Discount\Module\Exceptions\Rule\Discount\DiscountLimitHasEnded;
use Shop\Discount\Module\Exceptions\Rule\Discount\DiscountNotStarted;
use Shop\Discount\Module\Services\DiscountManager;

final class SyncBasketDiscountListAction extends AbstractBasketDiscountAction
{
    private bool $change = false;

    public function handle(): bool
    {
        if ($this->basket->discountList->isEmpty()) {
            return $this->change;
        }

        try {
            $this->validate();

            $this->processDiscountList();
        } catch (BasketIsEmpty) {
            $this->clearDiscountList();
        } catch (BasketDisableChange) {
            // ---
        }

        return $this->change;
    }

    private function clearDiscountList(): void
    {
        (new ClearBasketDiscountListAction($this->basket))->handle();

        $this->change = true;
    }

    private function processDiscountList(): void
    {
        $this->basket->discountList
            ->each(function (BasketDiscount $basketDiscount): void {
                try {
                    $this->syncBasketDiscount($basketDiscount);
                } catch (DiscountLimitHasEnded|DiscountNotStarted|DiscountExpired) {
                    $this->cancelBasketDiscount($basketDiscount);
                }
            });
    }

    private function syncBasketDiscount(BasketDiscount $basketDiscount): void
    {
        $service = DiscountManager::service($basketDiscount->discount);

        $appliedValue = match ($basketDiscount->discount->type) {
            DiscountTypeEnum::PERCENTAGE => $service->calculateTotalApplied($this->basket->amounts->products),
            default => $service->calculateTotalApplied(),
        };

        if ($basketDiscount->applied_value === $appliedValue) {
            return;
        }

        $data = UpdateBasketDiscountData::from(['title' => $basketDiscount->discount->title, 'appliedValue' => $appliedValue]);
        (new UpdateBasketDiscountAction($this->basket, $basketDiscount, $data))->handle();

        $this->change = true;
    }

    private function cancelBasketDiscount(BasketDiscount $basketDiscount): void
    {
        $data = CancelBasketDiscountData::fromEntity($basketDiscount->discount);
        (new CancelBasketDiscountAction($this->basket, $data))->handle();

        $this->change = true;
    }
}
