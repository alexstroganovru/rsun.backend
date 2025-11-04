@php
    use Http\Project\Module\Http\Responses\Basket\BasketResponse;
    use Http\Project\Module\Http\Responses\Basket\Product\Extended\BasketExtendedProductResponse;

    /** @var BasketResponse $basket */
    /** @var BasketExtendedProductResponse $product */

    $productInBasket = $basket->productList->data->where('id', $product->id)->first();
    $quantity = $productInBasket !== null ? $productInBasket->attributes->quantity : 0;

    $productClass = '';
    $quantity > 0 && $productClass = ' isActive';
    $product->attributes->inStock < $product->attributes->minimal && $productClass = ' isDisabled';
@endphp

                                        <div id="{{ $product->id }}" class="subProductBasket js-product{!! $productClass !!}">
                                            <div class="subProductBasket-inner">
                                                <i class="icon icon-product-variant"></i>
                                                <div class="subProductBasket-wrap">
                                                    <div class="subProductBasket-content">
                                                        <div class="subProductBasket-title">{{ $product->attributes->title }}</div>
<?php                                             ?>@if(!$product->attributes->article !== null || $product->attributes->minimal > 1)
                                                        <ul class="subProductBasket-annotation">
<?php                                                 ?>@if(!$product->attributes->article !== null)
                                                            <li class="subProductBasket-article">
                                                                арт. {{ $product->attributes->article }}
                                                            </li>
<?php                                                 ?>@endif
<?php                                                 ?>@if($product->attributes->minimal > 1)
                                                            <li class="subProductBasket-volume">
                                                                по {{ $product->attributes->minimal }} {{ $product->attributes->unit }}
                                                            </li>
<?php                                                 ?>@endif
                                                        </ul>
<?php                                             ?>@endif
                                                    </div>
                                                    <div class="subProductBasket-price">
                                                        <b class="default">
                                                            {!! printPrice($product->attributes->price, $product->attributes->currency) !!}
                                                        </b>
                                                    </div>
                                                    <div class="subProductBasket-form">
<?php                                             ?>@if($product->attributes->inStock < $product->attributes->minimal)
                                                        <div class="subProductBasket-no-product">
                                                            <a href="javascript:void(0)">Нет в наличии</a>
                                                        </div>
<?php                                             ?>@else
                                                        <form action="{{ route('web.project.basket.product.add') }}" method="POST">
                                                            @csrf
                                                            <input type="hidden" name="productId" value="{{ $product->id }}" autocomplete="off">
                                                            <input type="hidden" name="quantity" value="{{ $quantity }}" data-value="{{ $quantity }}" autocomplete="off">

                                                            <button class="js-product-decrement" data-min="{{ $product->attributes->minimal }}">
                                                                <i class="icon icon-product-decrement">-</i>
                                                            </button>
                                                            <span>
                                                                <span class="js-product-text-count">{{ $quantity }}</span>
<?php                                                     ?>@if($product->attributes->unit !== null)
                                                                <span>{{ $product->attributes->unit }}</span>
<?php                                                     ?>@endif
                                                            </span>
                                                            <button class="js-product-increment" data-min="{{ $product->attributes->minimal }}">
                                                                <i class="icon icon-product-increment">+</i>
                                                            </button>
                                                        </form>
                                                        <a class="js-sub-product-delete"
                                                           href="javascript:void(0)">
                                                            <i class="icon icon-sub-product-delete"></i>
                                                        </a>
<?php                                             ?>@endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
