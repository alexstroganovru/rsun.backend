<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Controllers\Web;

use App\View\Components\Breadcrumbs\BreadcrumbData;
use App\View\Components\Breadcrumbs\BreadcrumbElementData;
use Http\Project\Module\Http\Requests\Web\Basket\Coupon\ApplyCouponBasketWebRequest;
use Http\Project\Module\Http\Requests\Web\Basket\Coupon\CancelCouponBasketWebRequest;
use Http\Project\Module\Http\Requests\Web\Basket\CreateOrderBasketWebRequest;
use Http\Project\Module\Http\Requests\Web\Basket\Product\AddProductBasketWebRequest;
use Http\Project\Module\Http\Requests\Web\Basket\Product\DeleteProductBasketWebRequest;
use Http\Project\Module\Http\Requests\Web\Basket\Product\DeleteProductListBasketWebRequest;
use Http\Project\Module\Services\Contracts\ProjectBasketHttpServiceContract;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Project\Default\Module\Data\Basket\Coupon\ApplyProjectBasketCouponData;
use Project\Default\Module\Data\Basket\Coupon\CancelProjectBasketCouponData;
use Project\Default\Module\Data\Basket\GetProjectBasketData;
use Project\Default\Module\Data\Basket\Product\AddProjectBasketProductData;
use Project\Default\Module\Data\Basket\Product\DeleteProjectBasketProductData;
use Project\Default\Module\Data\Basket\Product\DeleteProjectBasketProductListData;
use Project\Default\Module\Data\Order\CreateProjectOrderByBasketData;
use Project\Default\Module\Exceptions\Entity\Basket\Coupon\ProjectCouponNotFound;
use Project\Default\Module\Exceptions\Entity\Basket\ProjectBasketNotFound;
use Project\Default\Module\Exceptions\Rule\Project\ProjectDisableChange;
use Project\Product\Module\Exceptions\Entity\ProjectProduct\ProjectProductNotFound;
use Shop\Basket\Module\Exceptions\Entity\Basket\BasketNotFound;
use Shop\Basket\Module\Exceptions\Rule\Basket\BasketIsEmpty;
use Shop\Basket\Module\Exceptions\Rule\BasketProduct\BasketProductMinimalNotMultipleQuantity;
use Shop\Basket\Module\Exceptions\Rule\BasketProduct\BasketProductStockLimitHasBeenExceeded;
use Shop\Coupon\Module\Exceptions\Entity\Coupon\CouponNotFound;
use Shop\Product\Module\Exceptions\Entity\Product\ProductNotFound;
use Spatie\LaravelData\DataCollection;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Throwable;

class ProjectBasketWebController extends AbstractWebController
{
    private ProjectBasketHttpServiceContract $serviceBasket;

    public function __construct()
    {
        parent::__construct();

        $this->serviceBasket = $this->service->basket(GetProjectBasketData::from([
            'userId' => auth()?->id(),
            'sessionId' => session()?->getId(),
        ]));
    }

    public function index(): View
    {
        try {
            return view($this->service->generateTemplateName('basket.index'), [
                'breadcrumb' => new BreadcrumbData(
                    breadcrumbs: BreadcrumbElementData::collect(
                        collect([
                            BreadcrumbElementData::from(['title' => 'Корзина']),
                        ]),
                        DataCollection::class
                    )
                ),
            ]);
        } catch (Throwable $e) {
            report($e);
            abort(Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function data(): JsonResponse
    {
        try {
            return response()->json($this->serviceBasket->getData());
        } catch (Throwable $e) {
            return $this->throwable($e);
        }
    }

    public function productList(): JsonResponse
    {
        try {
            return response()->json($this->serviceBasket->getExtendedProductList());
        } catch (Throwable $e) {
            return $this->throwable($e);
        }
    }

    public function clear(): JsonResponse
    {
        try {
            $this->serviceBasket->clear();

            return response()->json([], Response::HTTP_NO_CONTENT);
        } catch (Throwable $e) {
            return $this->throwable($e);
        }
    }

    public function addProduct(AddProductBasketWebRequest $request): JsonResponse
    {
        try {
            $this->serviceBasket->addProduct(AddProjectBasketProductData::fromRequest($request));

            return response()->json([], Response::HTTP_NO_CONTENT);
        } catch (ProductNotFound|ProjectProductNotFound) {
            return response()->json(['message' => __('Product not found')], Response::HTTP_NOT_FOUND);
        } catch (BasketProductStockLimitHasBeenExceeded) {
            return response()->json(['message' => __('Stock limit exceeded')], Response::HTTP_BAD_REQUEST);
        } catch (BasketProductMinimalNotMultipleQuantity) {
            return response()->json(['message' => __('Product quantity is not minimal')], Response::HTTP_BAD_REQUEST);
        } catch (Throwable $e) {
            return $this->throwable($e);
        }
    }

    public function deleteProduct(DeleteProductBasketWebRequest $request): JsonResponse
    {
        try {
            $this->serviceBasket->deleteProduct(DeleteProjectBasketProductData::fromRequest($request));

            return response()->json([], Response::HTTP_NO_CONTENT);
        } catch (ProductNotFound|ProjectProductNotFound) {
            return response()->json(['message' => __('Product not found')], Response::HTTP_NOT_FOUND);
        } catch (Throwable $e) {
            return $this->throwable($e);
        }
    }

    public function deleteProductList(DeleteProductListBasketWebRequest $request): JsonResponse
    {
        try {
            $this->serviceBasket->deleteProductList(DeleteProjectBasketProductListData::fromRequest($request));

            return response()->json([], Response::HTTP_NO_CONTENT);
        } catch (Throwable $e) {
            return $this->throwable($e);
        }
    }

    public function applyCoupon(ApplyCouponBasketWebRequest $request): JsonResponse
    {
        try {
            $this->serviceBasket->applyCoupon(ApplyProjectBasketCouponData::fromRequest($request));

            return response()->json([], Response::HTTP_NO_CONTENT);
        } catch (CouponNotFound|ProjectCouponNotFound) {
            return response()->json(['message' => __('Coupon not found')], Response::HTTP_NOT_FOUND);
        } catch (Throwable $e) {
            return $this->throwable($e);
        }
    }

    public function cancelCoupon(CancelCouponBasketWebRequest $request): JsonResponse
    {
        try {
            $this->serviceBasket->cancelCoupon(CancelProjectBasketCouponData::fromRequest($request));

            return response()->json([], Response::HTTP_NO_CONTENT);
        } catch (CouponNotFound|ProjectCouponNotFound) {
            return response()->json(['message' => __('Coupon not found')], Response::HTTP_NOT_FOUND);
        } catch (Throwable $e) {
            return $this->throwable($e);
        }
    }

    public function createOrder(CreateOrderBasketWebRequest $request): JsonResponse|RedirectResponse
    {
        try {
            return response()->json(
                $this->service->createOrderByBasket(
                    $this->serviceBasket->get(),
                    CreateProjectOrderByBasketData::fromRequest($request)
                )->getData()
            );
        } catch (Throwable $e) {
            return $this->throwable($e);
        }
    }

    private function throwable(Throwable $e): JsonResponse
    {
        if ($e instanceof ProjectDisableChange) {
            return response()->json(['message' => __('Project is disabled')], Response::HTTP_METHOD_NOT_ALLOWED);
        }

        if ($e instanceof BasketIsEmpty || $e instanceof BasketNotFound || $e instanceof ProjectBasketNotFound) {
            return response()->json(['message' => __('Basket is empty')], Response::HTTP_BAD_REQUEST);
        }

        report($e);
        return response()->json(['message' => __('Internal server error')], Response::HTTP_INTERNAL_SERVER_ERROR);
    }
}
