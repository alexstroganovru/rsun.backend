@extends('http_project::default.layouts.base')
@php
    use Http\Project\Module\Http\Responses\Order\OrderResponse;

    /** @var OrderResponse $order */
@endphp

@section('wrap')
    <h1>Order</h1>
    <p>Template: Default</p>

    @dump($order->toArray())

@endsection
