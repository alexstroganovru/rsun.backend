@extends('http_project::ximiia.layouts.page')
@php
    use Http\Project\Module\Http\Responses\Basket\BasketResponse;
    use Http\Project\Module\Http\Responses\Basket\Product\Extended\BasketExtendedProductListResponse;

    /** @var string $templateDir */

    /** @var BasketResponse $basket */
    /** @var BasketExtendedProductListResponse $productList */
@endphp

@section('content')
    <section id="basket" class="basket">
        <div class="basket-inner">
            <main class="basket-wrap">
                <div class="basket-title">Корзина</div>
                <section class="basket-loading">загрузка...</section>
            </main>
        </div>
    </section>
@php /* <script type="module" src="http://172.20.10.4:5173/src/main.ts"></script> */ @endphp
@endsection
@section('head')
    <link rel="stylesheet" href="{{ $templateDir }}/vue/basket/index.css" />
@endsection
@section('footer')
    <script type="module" src="{{ $templateDir }}/vue/basket/index.js"></script>
@endsection
