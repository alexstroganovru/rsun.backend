<?php

declare(strict_types=1);

namespace Shop\Basket\Module\Actions\Discount;

use Shop\Basket\Module\Data\BasketDiscount\CreateBasketDiscountData;
use Shop\Basket\Module\Entities\Basket;
use Shop\Basket\Module\Entities\BasketDiscount;
use Shop\Basket\Module\Exceptions\Rule\BasketDiscount\BasketDiscountAlreadyApplied;
use Shop\Discount\Module\Dictionaries\DiscountDictionary;

final class CreateBasketDiscountAction extends AbstractBasketDiscountAction
{
    public function __construct(
        public Basket $basket,
        public CreateBasketDiscountData $data
    ) {
        parent::__construct($basket);
    }

    public function handle(): BasketDiscount
    {
        $this->validate();

        return $this->repository->discount()->create($this->basket, $this->data);
    }

    public function validate(): void
    {
        parent::validate();

        $this->basket->discountList->firstWhere(DiscountDictionary::FIELD_RELATION_ID, $this->data->discountId) &&
        throw new BasketDiscountAlreadyApplied();
    }
}
