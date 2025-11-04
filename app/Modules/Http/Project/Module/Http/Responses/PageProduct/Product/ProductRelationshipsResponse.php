<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\PageProduct\Product;

use Http\Project\Module\Http\Responses\AbstractResponse;
use Http\Project\Module\Http\Responses\PageProduct\Product\Brand\ProductBrandResponse;
use Http\Project\Module\Http\Responses\PageProduct\Product\Flag\ProductFlagListResponse;
use Http\Project\Module\Http\Responses\PageProduct\Product\Flag\ProductFlagResponse;
use Http\Project\Module\Http\Responses\PageProduct\Product\Specification\ProductSpecificationListResponse;
use Http\Project\Module\Http\Responses\PageProduct\Product\Specification\ProductSpecificationResponse;
use Project\Product\Module\Entities\ProjectProduct;
use Shop\Product\Module\Entities\Flag\ProductFlag;
use Shop\Product\Module\Entities\Specification\ProductSpecificationValue;
use Spatie\LaravelData\DataCollection;

class ProductRelationshipsResponse extends AbstractResponse
{
    public function __construct(
        public readonly ?ProductBrandResponse $brand,
        public readonly ?ProductFlagListResponse $flagList = null,
        public readonly ?ProductSpecificationListResponse $specificationList = null,
    ) {}

    public static function fromEntity(ProjectProduct $projectProduct): self
    {
        return self::from([
            'brand' => $projectProduct->product->brand ?
                ProductBrandResponse::fromEntity($projectProduct->product->brand) : null,
            'flagList' => $projectProduct->product->flagList && $projectProduct->product->flagList->count() > 0 ?
                new ProductFlagListResponse(
                    data: ProductFlagResponse::collect(
                        $projectProduct->product->flagList
                            ->map(static fn (ProductFlag $productFlag) => ProductFlagResponse::fromEntity($productFlag)),
                        DataCollection::class
                    ),
                    count: $projectProduct->product->flagList->count()
                ) : null,
            'specificationList' => $projectProduct->product->specificationList &&
                $projectProduct->product->specificationList->count() > 0 ?
                    new ProductSpecificationListResponse(
                        data: ProductSpecificationResponse::collect(
                            $projectProduct->product->specificationList
                                ->map(static fn (ProductSpecificationValue $productSpecification) => ProductSpecificationResponse::fromEntity($productSpecification)),
                            DataCollection::class
                        ),
                        count: $projectProduct->product->specificationList->count()
                    ) : null,
        ]);
    }
}
