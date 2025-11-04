@php
    use Http\Project\Module\Http\Responses\PageDefault\Component\PageComponentResponse;
    use Http\Project\Module\Http\Responses\PageDefault\Component\Subpage\ComponentSubpageContentResponse;

    /** @var PageComponentResponse $component */

    /** @var ComponentSubpageContentResponse $content */
    $content = $component->content;
@endphp
<section>
    <h1>ComponentSubpage - Default</h1>
    <p>Template: Ximiia</p>

<?php ?>@foreach($content->pageList->data as $page)
        @dump($page->toArray())
<?php ?>@endforeach
</section>
