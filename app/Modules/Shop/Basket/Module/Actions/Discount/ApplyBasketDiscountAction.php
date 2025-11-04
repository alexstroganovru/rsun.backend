<?php

declare(strict_types=1);

namespace Shop\Basket\Module\Actions\Discount;

use Shop\Basket\Module\Data\BasketDiscount\ApplyBasketDiscountData;
use Shop\Basket\Module\Data\BasketDiscount\CreateBasketDiscountData;
use Shop\Basket\Module\Entities\Basket;
use Shop\Basket\Module\Entities\BasketDiscount;
use Shop\Basket\Module\Exceptions\Rule\BasketDiscount\BasketDiscountAlreadyApplied;
use Shop\Basket\Module\Exceptions\Rule\BasketDiscount\BasketDiscountMultiNotAllowed;
use Shop\Discount\Module\Dictionaries\DiscountDictionary;
use Shop\Discount\Module\Entities\Discount;
use Shop\Discount\Module\Enums\DiscountTypeEnum;
use Shop\Discount\Module\Services\DiscountManager;

final class ApplyBasketDiscountAction extends AbstractBasketDiscountAction
{
    private ?Discount $discount = null;

    public function __construct(
        public Basket $basket,
        public ApplyBasketDiscountData $data
    ) {
        parent::__construct($basket);
    }

    public function handle(): BasketDiscount
    {
        $this->discount = $this->repository->discount()->realDiscount()->findById($this->data->discountId);

        $this->validate();

        return $this->createBasketDiscount();
    }

    public function validate(): void
    {
        parent::validate();

        $this->basket->discountList->firstWhere(DiscountDictionary::FIELD_RELATION_ID, $this->data->discountId) &&
        throw new BasketDiscountAlreadyApplied();

        ((! $this->discount->is_multi && $this->basket->discountList->isNotEmpty()) ||
            $this->basket->discountList->contains(DiscountDictionary::FIELD_IS_MULTI, false)
        ) && throw new BasketDiscountMultiNotAllowed();

        // TODO: Implement check basket discount rules
    }

    private function createBasketDiscount(): BasketDiscount
    {
        $service = DiscountManager::service($this->discount);

        return (new CreateBasketDiscountAction($this->basket, CreateBasketDiscountData::from([
            'discountId' => $this->discount->getKey(),
            'title' => $this->discount->title,
            'appliedValue' => match ($this->discount->type) {
                DiscountTypeEnum::PERCENTAGE => $service->calculateTotalApplied($this->basket->amounts->products),
                default => $service->calculateTotalApplied(),
            },
        ])))->handle();
    }
}
