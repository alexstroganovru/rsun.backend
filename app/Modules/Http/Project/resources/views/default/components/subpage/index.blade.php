@php
    use Http\Project\Module\Http\Responses\PageDefault\Component\PageComponentResponse;
    use Http\Project\Module\Http\Responses\PageDefault\Component\Subpage\ComponentSubpageContentResponse;

    /** @var PageComponentResponse $component */
@endphp
@includeWhen(
    $component->content instanceof ComponentSubpageContentResponse,
    'http_project::default.components.subpage.template.'.($component->content->template ?? 'default'),
    ['component' => $component]
)
