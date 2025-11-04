@php
    use Http\Project\Module\Http\Responses\Basket\BasketResponse;
    use Http\Project\Module\Http\Responses\Basket\Product\BasketProductResponse;
    use Http\Project\Module\Http\Responses\PageDefault\Component\Category\ComponentCategoryProductResponse;
    use Http\Project\Module\Http\Responses\PageDefault\Component\Category\Flag\ComponentCategoryProductFlagResponse;

    /** @var BasketResponse $basket */
    /** @var ?BasketProductResponse $productInBasket */

    /** @var ComponentCategoryProductResponse $product */

    $productInBasket = $basket->productList->data->where('id', $product->id)->first();
    $quantity = $productInBasket !== null ? $productInBasket->attributes->quantity : 0;

    $productClass = '';
    $productInBasket !== null && $productClass = ' isActive';
    $product->attributes->inStock < $product->attributes->minimal && $productClass = ' isDisabled';
@endphp

        <article id="{{ $product->id  }}" class="productCard js-product{!! $productClass !!}">
            <div class="productCard-inner">
                <div class="productCard-wrap">
                    <div class="productCard-content">
                        {{--
                        <div class="productCard-image-slider">
                            <div>
                                <img src="/img/bumaga-uralochka.jpg">
                            </div>
                        </div>
                        --}}
                        <div class="productCard-images">
                            <div class="productCard-no-image">
                                <i class="icon icon-product-no-photo"></i>
                            </div>
                        </div>
                        <div class="productCard-title">
<?php                 ?>@if($product->relationships->flagList && $product->relationships->flagList->count > 0)
                            <ul class="productCard-flags">
<?php                     ?>@foreach($product->relationships->flagList->data as $flag)
<?php                         ?>@php /** @var ComponentCategoryProductFlagResponse $flag */ @endphp
                                <li style="background-color: {{ $flag->attributes->bgColor }}; color: {{ $flag->attributes->color  }};">{{ mb_strtolower($flag->attributes->title) }}</li>
<?php                     ?>@endforeach
                            </ul>
<?php                 ?>@endif
                            <a href="{{ $product->links->self }}">{{ $product->attributes->title }}</a>
                        </div>
<?php             ?>@if($product->relationships->children && $product->relationships->children->count > 0)
                        <div class="productCard-variants">
                            <ul>
                                <li><b>{{ $product->attributes->variant }}</b></li>
<?php                     ?>@foreach($product->relationships->children->data as $childProduct)
<?php                         ?>@php /** @var ComponentCategoryProductResponse $childProduct */ @endphp
                                <li>
                                    <a href="{{ $childProduct->links->self }}" data-target="{{ $childProduct->id }}" <?php
                                       ?>@if($childProduct->attributes->inStock < $childProduct->attributes->minimal)class="isDisabled"@endif<?php
                                       ?>>{{ $childProduct->attributes->variant }}</a>
                                </li>
<?php                     ?>@endforeach
                            </ul>
                        </div>
<?php             ?>@endif
                        <div class="productCard-annotation">{{ $product->attributes->annotation }}</div>
                        <div class="productCard-price">
                            <b class="default">
                                {!! printPrice($product->attributes->price, $product->attributes->currency) !!}
                            </b>
                        </div>
                        <a class="productCard-link" href="{{ $product->links->self }}"></a>
                    </div>
                    <div class="productCard-form">
<?php             ?>@if($product->attributes->inStock < $product->attributes->minimal)
                        <a class="outOfStock" href="javascript:void(0)">
                            <span>Нет в наличии</span>
                            <span>Скрыть форму</span>
                        </a>
<?php             ?>@else
                        <form action="{{ route('web.project.basket.product.add') }}" method="POST">
                            @csrf
                            <input type="hidden" name="productId" value="{{ $product->id }}" autocomplete="off">

                            <button class="js-product-toBasket" data-min="{{  $product->attributes->minimal }}">
                                В корзину
                                <i class="icon icon-product-toBasket"></i>
                            </button>
                        </form>
                        <form action="{{ route('web.project.basket.product.add') }}" method="POST">
                            @csrf
                            <input type="hidden" name="productId" value="{{ $product->id }}" autocomplete="off">
                            <input type="hidden" name="quantity" value="{{ $quantity }}" data-value="{{ $quantity }}" autocomplete="off">

                            <button class="js-product-decrement" data-min="{{  $product->attributes->minimal }}">
                                <i class="icon icon-product-decrement">-</i>
                            </button>
                            <span>
                                <span class="js-product-text-count">{!! $quantity !!}</span>
<?php                     ?>@if($product->attributes->unit)
                                <span>{{ $product->attributes->unit }}</span>
<?php                     ?>@endif
                            </span>
                            <button class="js-product-increment" data-min="{{  $product->attributes->minimal }}">
                                <i class="icon icon-product-increment">+</i>
                            </button>
                        </form>
<?php             ?>@endif
                    </div>
                </div>
            </div>
        </article>
