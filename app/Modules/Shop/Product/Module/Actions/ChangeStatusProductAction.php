<?php

declare(strict_types=1);

namespace Shop\Product\Module\Actions;

use Shop\Product\Module\Data\Product\ChangeStatusProductData;
use Shop\Product\Module\Dictionaries\ProductDictionary;
use Shop\Product\Module\Entities\Product;
use Shop\Product\Module\Enums\ProductStatusEnum;
use Shop\Product\Module\Exceptions\Entity\Product\ProductNotChangeStatus;

final class ChangeStatusProductAction extends AbstractProductAction
{
    public function __construct(
        public Product $product,
        public ChangeStatusProductData $data
    ) {
        parent::__construct($product);
    }

    public function handle(): void
    {
        if ($this->product->{ProductDictionary::FIELD_STATUS} === $this->data->status) {
            return;
        }

        $this->validate();

        match ($this->data->status) {
            ProductStatusEnum::NEW => throw new ProductNotChangeStatus('The product cannot change the status to NEW'),
            // TODO: добавить обработку статусов
            default => $this->repository->changeStatus($this->product, $this->data)
        };
    }

    public function validate(): void
    {
        parent::validate();

        match ($this->product->{ProductDictionary::FIELD_STATUS}) {
            // TODO: добавить обработку статусов
            default => null
        };
    }
}
