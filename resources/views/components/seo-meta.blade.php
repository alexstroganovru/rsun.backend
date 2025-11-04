@if(isset($title) && $title !== null)
    <title>{{ $title }} - {{ config('app.name') }}</title>
@endif
@if(isset($description) && $description !== null)
    <meta name="description" content="{{ $description }}">
@endif
@if(isset($keywords) && $keywords !== null)
    <meta name="keywords" content="{{ $keywords }}">
@endif
