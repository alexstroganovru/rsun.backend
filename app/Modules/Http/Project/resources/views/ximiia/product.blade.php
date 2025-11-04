@extends('http_project::ximiia.layouts.page')
@php
    use Http\Project\Module\Http\Responses\Basket\BasketResponse;
    use Http\Project\Module\Http\Responses\Basket\Product\BasketProductResponse;
    use Http\Project\Module\Http\Responses\PageProduct\Product\ProductResponse;
    use Http\Project\Module\Http\Responses\PageProduct\Product\ProductListResponse;
    use Http\Project\Module\Http\Responses\PageProduct\Product\Flag\ProductFlagResponse;
    use Http\Project\Module\Http\Responses\PageProduct\Product\Specification\ProductSpecificationResponse;

    /** @var BasketResponse $basket */
    /** @var ?BasketProductResponse $productInBasket */

    /** @var ProductResponse $product */
    /** @var ProductListResponse $siblingList */

    $productInBasket = $basket->productList->data->where('id', $product->id)->first();
    $quantity = $productInBasket !== null ? $productInBasket->attributes->quantity : 0;
@endphp

@section('content')
    <div class="page-product">
        <section class="product js-product{!! $productInBasket !== null ? " isActive" : "" !!}">
            <div class="product-inner">
                <div class="product-wrap">
                    <div class="product-title">
<?php             ?>@if($product->relationships->flagList && $product->relationships->flagList->count > 0)
                        <ul class="product-flags">
<?php                 ?>@foreach($product->relationships->flagList->data as $flag)
<?php                     ?>@php /** @var ProductFlagResponse $flag */ @endphp
                            <li style="background-color: {{ $flag->attributes->bgColor }}; color: {{ $flag->attributes->color  }};">{{ mb_strtolower($flag->attributes->title) }}</li>
<?php                 ?>@endforeach
                        </ul>
<?php             ?>@endif
                        <h1>{{ $product->attributes->title }}</h1>
                    </div>
<?php         ?>@if($product->attributes->article)
                    <div class="product-article"><b>арт.</b> {{ $product->attributes->article }}</div>
<?php         ?>@endif
                    <div class="product-images">
                    {{--
                        <div class="product-image-slider">
                            <img src="/img/bumaga-uralochka.jpg">
                        </div>
                    --}}
                        <div class="product-no-image">
                            <i class="icon icon-product-no-photo"></i>
                        </div>
                    </div>
                    <div class="product-content">
                        <div class="product-base">
                            <div class="product-buy">
                                <div class="product-price">
                                    <b class="default">
                                        {!! printPrice($product->attributes->price, $product->attributes->currency) !!}
                                    </b>
                                </div>
<?php                     ?>@if($siblingList !== null && $siblingList->count > 1)
                                <div class="product-variants">
                                    <ul>
<?php                             ?>@foreach($siblingList->data as $sibling)
<?php                                 ?>@php /** @var ProductResponse $sibling */ @endphp
                                        <li>
<?php                                 ?>@if($product->id === $sibling->id)
                                            <b <?php
                                                    ?>@if($sibling->attributes->inStock < $sibling->attributes->minimal)class="isDisabled"@endif<?php
                                                ?>>{{ $sibling->attributes->variant }}</b>
<?php                                 ?>@else
                                            <a href="{{ $sibling->links->self }}" <?php
                                                   ?>@if($sibling->attributes->inStock < $sibling->attributes->minimal)class="isDisabled"@endif<?php
                                                ?>>{{ $sibling->attributes->variant }}</a>
<?php                                 ?>@endif
                                        </li>
<?php                             ?>@endforeach
                                    </ul>
                                </div>
<?php                     ?>@endif
                                <div class="product-form">
<?php                         ?>@if($product->attributes->inStock < $product->attributes->minimal)
                                    <a class="outOfStock" href="javascript:void(0)">Нет в наличии</a>
<?php                         ?>@else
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
                                        <input type="hidden" name="quantity" value="{{ $quantity  }}" data-value="{{ $quantity }}" autocomplete="off">

                                        <button class="js-product-decrement" data-min="{{  $product->attributes->minimal }}">
                                            <i class="icon icon-product-decrement">-</i>
                                        </button>
                                        <span>
                                            <span class="js-product-text-count">{!! $quantity !!}</span>
<?php                                 ?>@if($product->attributes->unit)
                                             <span>{{ $product->attributes->unit }}</span>
<?php                                 ?>@endif
                                        </span>
                                        <button class="js-product-increment" data-min="{{  $product->attributes->minimal }}">
                                            <i class="icon icon-product-increment">+</i>
                                        </button>
                                    </form>
<?php                         ?>@endif
                                </div>
<?php                     ?>@if($product->attributes->inStock >= $product->attributes->minimal && $product->attributes->minimal > 1)
                                <div class="product-buy-minimum">
                                    Минимальный объем
                                    <b>по {{$product->attributes->minimal}}</b>
<?php                         ?>@if($product->attributes->unit)
                                    <b>{{ $product->attributes->unit }}</b>
<?php                         ?>@endif
                                </div>
<?php                     ?>@endif
                            </div>
                            <div class="product-specifications">
<?php                     ?>@if($product->relationships->brand || $product->attributes->article)
                                <dl>
<?php                         ?>@if($product->relationships->brand)
                                    <dt>Торговая марка</dt>
                                    <dd>{{ $product->relationships->brand->attributes->title  }}</dd>
<?php                         ?>@endif
<?php                         ?>@if($product->attributes->article)
                                    <dt>Артикул</dt>
                                    <dd>{{ $product->attributes->article  }}</dd>
<?php                         ?>@endif
                                </dl>
<?php                     ?>@endif
<?php                     ?>@if($product->relationships->specificationList && $product->relationships->specificationList->count > 0)
                                <dl>
<?php                         ?>@foreach($product->relationships->specificationList->data as $specification)
<?php                             ?>@php /** @var ProductSpecificationResponse $specification */  @endphp
                                    <dt>{{ $specification->attributes->title }}</dt>
                                    <dd>{{ $specification->attributes->value }}</dd>
<?php                         ?>@endforeach
                                </dl>
<?php                     ?>@endif
<?php                     ?>@if($product->attributes->specification)
                                <div class="product-specifications-description">
                                    {{ $product->attributes->specification }}
                                </div>
<?php                     ?>@endif
                            </div>
                        </div>
                        <div class="product-tab js-product-tabs">
                            <nav class="product-tab-nav">
                                <ul class="product-tab-menu">
                                    <li class="isActive">
                                        <a href="javascript:void(0)">Описание</a>
                                        <i class="_left"></i><i class="_right"></i>
                                    </li>
                                </ul>
                            </nav>
                            <section class="product-tab-content">
                                <article class="isActive">{{ $product->attributes->description }}</article>
                            </section>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <div style="display: none">
        {{--
            <section class="page-product-footer">
                <section class="component component-product-similar-list">
                    <header class="component-header">
                        <div class="title">Похожие товары</div>
                    </header>
                    <main class="component-main">
                        <article class="productCard js-product">
                            <div class="productCard-inner">
                                <div class="productCard-wrap">
                                    <div class="productCard-content">
                                        <div class="productCard-images">
                                            <div class="productCard-image-slider">
                                                <div>
                                                    <img src="/img/bumaga-uralochka.jpg">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="productCard-title">
                                            <ul class="productCard-flags">
                                                <li class="isAction">акция</li>
                                            </ul>
                                            <a href="product.html">Туалетная бумага Уралочка</a>
                                        </div>
                                        <div class="productCard-annotation"></div>
                                        <div class="productCard-price">
                                            <b class="default">
                                                5.45
                                                <i class="icon icon-ruble">руб</i><small>рул</small>
                                            </b>
                                        </div>

                                        <a class="productCard-link" href="product.html"></a>
                                    </div>
                                    <div class="productCard-form">
                                        <form action="">
                                            <button class="js-product-toBasket">
                                                В корзину
                                                <i class="icon icon-product-toBasket"></i>
                                            </button>
                                        </form>
                                        <form action="">
                                            <button class="js-product-decrement">
                                                <i class="icon icon-product-decrement">-</i>
                                            </button>
                                            <span>
                                                                        <span class="js-product-text-count">1</span>
                                                                        <span>рул</span>
                                                                    </span>
                                            <button class="js-product-increment">
                                                <i class="icon icon-product-increment">+</i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </article>
                        <article class="productCard js-product">
                            <div class="productCard-inner">
                                <div class="productCard-wrap">
                                    <div class="productCard-content">
                                        <div class="productCard-images">
                                            <div class="productCard-no-image">
                                                <i class="icon icon-product-no-photo"></i>
                                            </div>
                                        </div>
                                        <div class="productCard-title">
                                            <ul class="productCard-flags">
                                                <li class="isNew">новинка</li>
                                            </ul>
                                            <a href="product.html">Туалетная бумага Любимая
                                                вторсырье, рулон</a>
                                        </div>
                                        <div class="productCard-annotation"></div>
                                        <div class="productCard-price">
                                            <b class="default">
                                                8.24 <i
                                                    class="icon icon-ruble">руб</i><small>рул</small>
                                            </b>
                                        </div>

                                        <a class="productCard-link" href="product.html"></a>
                                    </div>
                                    <div class="productCard-form">
                                        <form action="">
                                            <button class="js-product-toBasket">
                                                В корзину
                                                <i class="icon icon-product-toBasket"></i>
                                            </button>
                                        </form>
                                        <form action="">
                                            <button class="js-product-decrement">
                                                <i class="icon icon-product-decrement">-</i>
                                            </button>
                                            <span>
                                                                        <span class="js-product-text-count">1</span>
                                                                        <span>рул</span>
                                                                    </span>
                                            <button class="js-product-increment">
                                                <i class="icon icon-product-increment">+</i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </article>
                        <article class="productCard js-product isDisabled">
                            <div class="productCard-inner">
                                <div class="productCard-wrap">
                                    <div class="productCard-content-slider">
                                        <div class="productCard-content">
                                            <div class="productCard-images">
                                                <div class="productCard-no-image">
                                                    <i class="icon icon-product-no-photo"></i>
                                                </div>
                                            </div>
                                            <div class="productCard-title">
                                                <ul class="productCard-flags">
                                                    <li class="isPopular">популярное</li>
                                                </ul>
                                                <a href="product.html">
                                                    Туалетная бумага PUSH-OK Пушок вторсырье, рулон
                                                    115 гр
                                                </a>
                                            </div>
                                            <div class="productCard-annotation"></div>
                                            <div class="productCard-price">
                                                <b class="default">
                                                    9.36
                                                    <i class="icon icon-ruble">руб</i><small>рул</small>
                                                </b>
                                            </div>

                                            <a class="productCard-link" href="product.html"></a>
                                        </div>
                                        <div class="productCard-content">
                                            <!-- TODO: Форма сбора контактов для уведомления о поступление товара -->
                                        </div>
                                    </div>
                                    <div class="productCard-form">
                                        <a class="js-product-wrap-toggle" href="javascript:void(0)">
                                            <span>Нет в наличии</span>
                                            <span>Скрыть форму</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </article>
                        <article class="productCard js-product">
                            <div class="productCard-inner">
                                <div class="productCard-wrap">
                                    <div class="productCard-content">
                                        <div class="productCard-images">
                                            <div class="productCard-no-image">
                                                <i class="icon icon-product-no-photo"></i>
                                            </div>
                                        </div>
                                        <div class="productCard-title">
                                            <ul class="productCard-flags">
                                                <li class="isSale">скидка</li>
                                            </ul>
                                            <a href="product.html">
                                                Туалетная бумага "ЛИЛИЯ" 2-х сл. 4шт БЕЛАЯ 13метров
                                                /12/
                                            </a>
                                        </div>
                                        <div class="productCard-annotation"></div>
                                        <div class="productCard-price">
                                            <b class="default">
                                                9.75
                                                <i class="icon icon-ruble">руб</i><small>рул</small>
                                            </b>
                                        </div>

                                        <a class="productCard-link" href="product.html"></a>
                                    </div>
                                    <div class="productCard-form">
                                        <form action="">
                                            <button class="js-product-toBasket">
                                                В корзину
                                                <i class="icon icon-product-toBasket"></i>
                                            </button>
                                        </form>
                                        <form action="">
                                            <button class="js-product-decrement">
                                                <i class="icon icon-product-decrement">-</i>
                                            </button>
                                            <span>
                                                                        <span class="js-product-text-count">1</span>
                                                                        <span>рул</span>
                                                                    </span>
                                            <button class="js-product-increment">
                                                <i class="icon icon-product-increment">+</i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </article>
                    </main>
                </section>
            </section>
        --}}
            <section class="productFly js-flyBasket-sticky{!! $productInBasket !== null ? " isActive" : "" !!}">
                <div class="productFly-inner">
                    <div class="productFly-wrap">
                        <div class="productFly-images">
                        {{--
                            <div class="productFly-image" style="background-image: url(/img/bumaga-uralochka.jpg)"></div>
                        --}}
                            <div class="productFly-no-image">
                                <i class="icon icon-product-no-photo"></i>
                            </div>
                        </div>
                        <div class="productFly-content">
                            <div class="productFly-title">{{ $product->attributes->title }}</div>
                            <ul class="productFly-annotation">
<?php                     ?>@if($product->attributes->article)
                                <li class="productFly-article"><b>арт.</b> {{ $product->attributes->article  }}</li>
<?php                      ?>@endif
<?php                      ?>@if($product->attributes->minimal > 1)
                                <li class="productFly-volume">
                                    <b>по {{$product->attributes->minimal}}</b>
<?php                         ?>@if($product->attributes->unit)
                                    <b>{{ $product->attributes->unit }}</b>
<?php                         ?>@endif
                                </li>
<?php                      ?>@endif
                            </ul>
                            <div class="productFly-price">
                                <b class="default">
                                    {!! printPrice($product->attributes->price, $product->attributes->currency) !!}
                                </b>
                            </div>
                        </div>
                        <div class="productFly-form">
                            <div>
                                <a class="js-product-toBasket-clone" href="javascript:void(0)">
                                    В корзину
                                    <i class="icon icon-product-toBasket"></i>
                                </a>
                            </div>
                            <div>
                                <a class="js-product-decrement-clone" href="javascript:void(0)">
                                    <i class="icon icon-product-decrement">-</i>
                                </a>
                                <span class="js-product-text-count">{{ $quantity }}</span>
                                <a class="js-product-increment-clone" href="javascript:void(0)">
                                    <i class="icon icon-product-increment">+</i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
@endsection
