@php
    use Http\Project\Module\Http\Responses\PageDefault\Component\PageComponentResponse;
    use Http\Project\Module\Http\Responses\PageDefault\Component\Multi\ComponentMultiContentResponse;

    /** @var PageComponentResponse $component */

    /** @var ComponentMultiContentResponse $content */
    $content = $component->content;
@endphp
@includeWhen(
    $component->content instanceof ComponentMultiContentResponse,
    'http_project::default.components.multi.template.'.($component->content->template ?? 'default'),
    ['componentList' => $content->componentList]
)
