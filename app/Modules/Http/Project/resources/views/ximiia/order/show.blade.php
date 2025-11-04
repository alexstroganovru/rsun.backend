@extends('http_project::ximiia.layouts.page')
@php
    use Http\Project\Module\Http\Responses\Order\OrderResponse;

    /** @var OrderResponse $order */
@endphp

@section('content')
    <section id="order" class="order">
        <div class="order-inner">
            <main class="order-wrap">
                <div class="order-title">Заказ</div>
                <section class="order-loading">загрузка...</section>

                @dump($order->toArray())
            </main>
        </div>
    </section>
@php /* <script type="module" src="http://172.20.10.4:5173/src/main.ts"></script> */ @endphp
@endsection
@section('head')
    <link rel="stylesheet" href="{{ $templateDir }}/vue/order/index.css" />
@endsection
@section('footer')
    <script type="module" src="{{ $templateDir }}/vue/order/index.js"></script>
@endsection
