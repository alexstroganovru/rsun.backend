<?php

declare(strict_types=1);

use Http\Project\Module\Http\Controllers\Web\ProjectBasketWebController;
use Http\Project\Module\Http\Controllers\Web\ProjectOrderWebController;
use Http\Project\Module\Http\Controllers\Web\ProjectWebController;
use Illuminate\Support\Facades\Route;

Route::group([], static function (): void {
    Route::get('/', [ProjectWebController::class, 'index'])->name('index');

    Route::get('/index.html', static fn () => redirect()->route('web.project.index'));

    Route::group(['prefix' => 'basket'], static function (): void {
        Route::get('/', [ProjectBasketWebController::class, 'index'])->name('basket.index');

        Route::group(['prefix' => 'api'], static function (): void {
            Route::get('data', [ProjectBasketWebController::class, 'data'])
                ->name('basket.api.data');
            Route::get('product-list', [ProjectBasketWebController::class, 'productList'])
                ->name('basket.api.productList');
        });

        Route::group(['prefix' => 'product'], static function (): void {
            Route::post('add', [ProjectBasketWebController::class, 'addProduct'])
                ->name('basket.product.add');
            Route::delete('delete', [ProjectBasketWebController::class, 'deleteProduct'])
                ->name('basket.product.delete');
            Route::delete('delete-list', [ProjectBasketWebController::class, 'deleteProductList'])
                ->name('basket.product.deleteList');
        });

        Route::group(['prefix' => 'coupon'], static function (): void {
            Route::post('apply', [ProjectBasketWebController::class, 'applyCoupon'])
                ->name('basket.coupon.apply');
            Route::delete('cancel', [ProjectBasketWebController::class, 'cancelCoupon'])
                ->name('basket.coupon.cancel');
        });

        Route::get('clear', [ProjectBasketWebController::class, 'clear'])->name('basket.clear');

        Route::post('create-order', [ProjectBasketWebController::class, 'createOrder'])
            ->name('basket.createOrder');
    });

    Route::group(['prefix' => 'order'], static function (): void {
        Route::group(['prefix' => '{orderId}'], static function (): void {
            Route::get('/', [ProjectOrderWebController::class, 'show'])->name('order.show');
        });
    });

    Route::get('{endpoint}', [ProjectWebController::class, 'page'])
        ->where('endpoint', '[a-zA-Z0-9\-/_\.]+')
        ->name('page');

    Route::fallback([ProjectWebController::class, 'error'])->name('error');
});
