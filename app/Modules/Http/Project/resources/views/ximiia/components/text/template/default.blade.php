@php
    use Http\Project\Module\Http\Responses\PageDefault\Component\PageComponentResponse;
    use Http\Project\Module\Http\Responses\PageDefault\Component\Text\ComponentTextContentResponse;

    /** @var PageComponentResponse $component */

    /** @var ComponentTextContentResponse $content */
    $content = $component->content;
@endphp
<section class="component component-text">
    <main class="component-main">
        <h1>{{ $content->title }}</h1>
        {!! $content->text !!}
    </main>
</section>
