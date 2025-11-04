<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\Order;

use Http\Project\Module\Http\Responses\AbstractResponse;
use Http\Project\Module\Http\Responses\Order\Contact\OrderContactResponse;
use Http\Project\Module\Http\Responses\Order\Coupon\OrderCouponListResponse;
use Http\Project\Module\Http\Responses\Order\Discount\OrderDiscountListResponse;
use Http\Project\Module\Http\Responses\Order\Invoice\OrderInvoiceListResponse;
use Http\Project\Module\Http\Responses\Order\Product\OrderProductListResponse;
use OpenApi\Annotations as OA;
use Shop\Order\Module\Entities\Order;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;
use Spatie\LaravelData\Attributes\Validation\Uuid;

/**
 * @OA\Schema(
 *    schema="OrderResponse",
 *
 *    @OA\Property(property="type", type="string", default="order"),
 *    @OA\Property(property="id", type="string", format="uuid"),
 *    @OA\Property(property="contact", ref="#/components/schemas/OrderContactResponse"),
 *    @OA\Property(property="productList", ref="#/components/schemas/OrderProductListResponse"),
 *    @OA\Property(property="couponList", ref="#/components/schemas/OrderCouponListResponse"),
 *    @OA\Property(property="discountList", ref="#/components/schemas/OrderDiscountListResponse"),
 *    @OA\Property(property="invoiceList", ref="#/components/schemas/OrderInvoiceListResponse"),
 * )
 */
class OrderResponse extends AbstractResponse
{
    public function __construct(
        #[Required, Uuid]
        public readonly string $id,
        #[Required, StringType]
        public readonly string $type,
        #[Required, DataCollectionOf(OrderContactResponse::class)]
        public readonly OrderContactResponse $contact,
        #[Required, DataCollectionOf(OrderProductListResponse::class)]
        public readonly OrderProductListResponse $productList,
        #[Required, DataCollectionOf(OrderCouponListResponse::class)]
        public readonly OrderCouponListResponse $couponList,
        #[Required, DataCollectionOf(OrderDiscountListResponse::class)]
        public readonly OrderDiscountListResponse $discountList,
        #[Required, DataCollectionOf(OrderInvoiceListResponse::class)]
        public readonly OrderInvoiceListResponse $invoiceList,
    ) {}

    public static function fromEntity(Order $order): self
    {
        return self::from([
            'id' => $order->getKey(),
            'type' => $order->getMorphClass(),
            'contact' => OrderContactResponse::fromEntity($order->contact),
            'productList' => OrderProductListResponse::fromCollection($order->productList),
            'couponList' => OrderCouponListResponse::fromCollection($order->couponList),
            'discountList' => OrderDiscountListResponse::fromCollection($order->discountList),
            'invoiceList' => OrderInvoiceListResponse::fromCollection($order->invoiceList),
        ]);
    }
}
