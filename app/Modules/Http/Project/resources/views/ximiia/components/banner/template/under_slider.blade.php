@php
    use Http\Project\Module\Http\Responses\PageDefault\Component\PageComponentResponse;
    use Http\Project\Module\Http\Responses\PageDefault\Component\Banner\ComponentBannerContentResponse;

    /** @var PageComponentResponse $component */

    /** @var ComponentBannerContentResponse $content */
    $content = $component->content;
@endphp
<section class="component component-tile-slider-main">
    <main class="component-main">
<?php ?>@foreach($content->bannerList->data as $banner)
        <article>{{ $banner->attributes->title }}</article>
<?php ?>@endforeach
    </main>
</section>
