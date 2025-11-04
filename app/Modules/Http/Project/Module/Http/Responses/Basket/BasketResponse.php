<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\Basket;

use Http\Project\Module\Http\Responses\AbstractResponse;
use Http\Project\Module\Http\Responses\Basket\Coupon\BasketCouponListResponse;
use Http\Project\Module\Http\Responses\Basket\Discount\BasketDiscountListResponse;
use Http\Project\Module\Http\Responses\Basket\Product\BasketProductListResponse;
use OpenApi\Annotations as OA;
use Shop\Basket\Module\Entities\Basket;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;
use Spatie\LaravelData\Attributes\Validation\Uuid;

/**
 * @OA\Schema(
 *    schema="BasketResponse",
 *
 *    @OA\Property(property="type", type="string", default="basket"),
 *    @OA\Property(property="id", type="string", format="uuid"),
 *    @OA\Property(property="productList", ref="#/components/schemas/BasketProductListResponse"),
 *    @OA\Property(property="couponList", ref="#/components/schemas/BasketCouponListResponse"),
 *    @OA\Property(property="discountList", ref="#/components/schemas/BasketDiscountListResponse"),
 *    @OA\Property(property="amounts", ref="#/components/schemas/BasketAmountsResponse"),
 * )
 */
class BasketResponse extends AbstractResponse
{
    public function __construct(
        #[Required, Uuid]
        public readonly string $id,
        #[Required, StringType]
        public readonly string $type,
        #[Required, DataCollectionOf(BasketProductListResponse::class)]
        public readonly BasketProductListResponse $productList,
        #[Required, DataCollectionOf(BasketCouponListResponse::class)]
        public readonly BasketCouponListResponse $couponList,
        #[Required, DataCollectionOf(BasketDiscountListResponse::class)]
        public readonly BasketDiscountListResponse $discountList,
        #[Required, ArrayType(BasketAmountsResponse::class)]
        public readonly BasketAmountsResponse $amounts,
    ) {}

    public static function fromEntity(Basket $basket): self
    {
        return self::from([
            'id' => $basket->getKey(),
            'type' => $basket->getMorphClass(),
            'productList' => BasketProductListResponse::fromCollection($basket->productList),
            'couponList' => BasketCouponListResponse::fromCollection($basket->couponList),
            'discountList' => BasketDiscountListResponse::fromCollection($basket->discountList),
            'amounts' => BasketAmountsResponse::fromEntity($basket),
        ]);
    }
}
