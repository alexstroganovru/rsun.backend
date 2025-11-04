@extends('http_project::default.layouts.base')
@php
    use Http\Project\Module\Http\Responses\Basket\BasketResponse;

    /** @var BasketResponse $basket */
@endphp

@section('wrap')
    <h1>Basket</h1>
    <p>Template: Default</p>

    @dump($basket->toArray())

@endsection
