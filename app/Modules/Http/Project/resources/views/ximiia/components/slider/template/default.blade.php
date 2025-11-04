@php
    use Http\Project\Module\Http\Responses\PageDefault\Component\PageComponentResponse;
    use Http\Project\Module\Http\Responses\PageDefault\Component\Slider\ComponentSliderContentResponse;

    /** @var PageComponentResponse $component */

    /** @var ComponentSliderContentResponse $content */
    $content = $component->content;
@endphp
<section class="component component-slider-main">
    <main class="component-main">
        <div class="sliders">
            <div class="sliders-main">
<?php     ?>@foreach($content->slideList->data as $slide)
                    <article class="slide">{{ $slide->title }}</article>
<?php     ?>@endforeach
            </div>
            <div class="sliders-footer"></div>
        </div>
    </main>
</section>
