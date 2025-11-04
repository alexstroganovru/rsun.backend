<?php

declare(strict_types=1);

use Http\Project\Module\Http\Controllers\Api\ProjectApiController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'v1'], static function (): void {
    Route::get('/', [ProjectApiController::class, 'index'])->name('index');

    Route::get('/index.html', static fn () => redirect()->route('api.project.index'));

    Route::group(['prefix' => 'basket'], static function (): void {
        // Route::get('/', [ProjectBasketApiController::class, 'data'])
        //     ->name('basket.api.index');
        // Route::get('product-list', [ProjectBasketApiController::class, 'productList'])
        //     ->name('basket.api.productList');

        Route::group(['prefix' => 'product'], static function (): void {
            // Route::post('add', [ProjectBasketApiController::class, 'addProduct'])->name('basket.product.add');
            // Route::delete('delete', [ProjectBasketApiController::class, 'deleteProduct'])->name('basket.product.delete');
            // Route::delete('delete-list', [ProjectBasketApiController::class, 'deleteProductList'])->name('basket.product.deleteList');
        });
        Route::group(['prefix' => 'coupon'], static function (): void {
            // Route::post('apply', [ProjectBasketApiController::class, 'applyCoupon'])->name('basket.coupon.apply');
            // Route::delete('cancel', [ProjectBasketApiController::class, 'cancelCoupon'])->name('basket.coupon.cancel');
        });

        // Route::get('clear', [ProjectBasketApiController::class, 'clear'])->name('basket.clear');

        // Route::post('create-order', [ProjectBasketApiController::class, 'createOrder'])->name('basket.createOrder');
    });

    Route::group(['prefix' => 'order'], static function (): void {
        Route::group(['prefix' => '{orderId}'], static function (): void {
            // Route::get('/', [ProjectOrderApiController::class, 'show'])->name('order.show');
        });
    });

    Route::get('{endpoint}', [ProjectApiController::class, 'page'])
        ->where('endpoint', '[a-zA-Z0-9\-/_\.]+')
        ->name('page');

    Route::fallback([ProjectApiController::class, 'error'])->name('error');
});
