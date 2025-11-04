@php
    use Http\Project\Module\Http\Responses\Basket\BasketResponse;
    use Http\Project\Module\Http\Responses\Basket\Product\Extended\BasketExtendedProductResponse;

    /** @var BasketResponse $basket */
    /** @var BasketExtendedProductResponse $product */

    $productInBasket = $basket->productList->data->where('id', $product->id)->first();
    $quantity = $productInBasket !== null ? $productInBasket->attributes->quantity : 0;

    $productClass = '';
    if($product->relationships->children) {
        // ---
    } else {
        $quantity > 0 && $productClass = ' isActive';
        $product->attributes->inStock < $product->attributes->minimal && $productClass = ' isDisabled';
    }
@endphp

                    <article class="productBasket js-product{!! $productClass !!}">
                        <div class="productBasket-inner">
                            <div class="productBasket-wrap">
                                <div class="productBasket-base">
                                    <div class="productBasket-header">
                                        <div class="productBasket-images">
                                            {{--
                                            <div class="productBasket-image" style="background-image: url(/img/bumaga-uralochka.jpg)"></div>
                                            --}}
                                            <div class="productBasket-no-image">
                                                <i class="icon icon-product-no-photo"></i>
                                                <i class="_left"></i>
                                                <i class="_right"></i>
                                            </div>
                                        </div>
                                        <div class="productBasket-content">
                                            <div class="productBasket-category">Туалетная бумага</div>
                                            <div class="productBasket-title">{{ $product->attributes->title }}</div>
<?php                                 ?>@if($product->relationships->children === null && ($product->attributes->article !== null || $product->attributes->minimal > 1))
                                            <ul class="productBasket-annotation">
<?php                                     ?>@if($product->attributes->article !== null)
                                                <li class="productBasket-article">
                                                    арт. {{ $product->attributes->article }}
                                                </li>
<?php                                     ?>@endif
<?php                                     ?>@if($product->attributes->minimal > 1)
                                                <li class="productBasket-volume">
                                                    по {{ $product->attributes->minimal }} {{ $product->attributes->unit }}
                                                </li>
<?php                                     ?>@endif
                                            </ul>
<?php                                 ?>@endif
                                        </div>
<?php                             ?>@if($product->relationships->children === null)
                                        <div class="productBasket-price">
                                            <b class="default">
                                                {!! printPrice($product->attributes->price, $product->attributes->currency) !!}
                                            </b>
                                        </div>
<?php                             ?>@endif
                                        <div class="productBasket-form">
<?php                                 ?>@if($product->relationships->children === null)
<?php                                     ?>@if($product->attributes->inStock < $product->attributes->minimal)
                                            <div class="productBasket-no-product">
                                                <a href="javascript:void(0)">Нет в наличии</a>
                                            </div>
<?php                                     ?>@else
                                            <form action="{{ route('web.project.basket.product.add') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="productId" value="{{ $product->id }}" autocomplete="off">
                                                <input type="hidden" name="quantity" value="{{ $quantity }}" data-value="{{ $quantity }}" autocomplete="off">

                                                <button class="js-product-decrement" data-min="{{ $product->attributes->minimal }}">
                                                    <i class="icon icon-product-decrement">-</i>
                                                </button>
                                                <span>
                                                    <span class="js-product-text-count">{{ $quantity }}</span>
<?php                                         ?>@if($product->attributes->unit)
                                                    <span>{{ $product->attributes->unit }}</span>
<?php                                         ?>@endif
                                                </span>
                                                <button class="js-product-increment" data-min="{{ $product->attributes->minimal }}">
                                                    <i class="icon icon-product-increment">+</i>
                                                </button>
                                            </form>
<?php                                    ?>@endif
<?php                                 ?>@endif
                                            <a class="js-product-delete" href="javascript:void(0)">
                                                <i class="icon icon-product-delete"></i>
                                                <i class="_left"></i>
                                                <i class="_right"></i>
                                            </a>
                                        </div>
                                    </div>
<?php                         ?>@if($product->relationships->children)
                                    <div class="productBasket-variants">
<?php                                   ?>@include('http_project::ximiia.basket.productChildrenCard', ['product' => $product])
<?php                             ?>@foreach($product->relationships->children->data as $subProduct)
<?php                                   ?>@include('http_project::ximiia.basket.productChildrenCard', ['product' => $subProduct])
<?php                             ?>@endforeach
                                    </div>
<?php                         ?>@endif
                                </div>
                                <div class="productBasket-total">
                                    <small>Общая сумма</small>
                                    <span>
                                        <b class="js-product-total-amount">0</b>
                                        <i class="icon icon-ruble">руб</i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </article>
