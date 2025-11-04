@php
    use Http\Project\Module\Http\Responses\PageDefault\Component\PageComponentResponse;
    use Http\Project\Module\Http\Responses\PageDefault\Component\Category\ComponentCategoryContentResponse;

    /** @var PageComponentResponse $component */
@endphp
@includeWhen(
    $component->content instanceof ComponentCategoryContentResponse,
    'http_project::default.components.category.template.'.($component->content->template ?? 'default'),
    ['component' => $component]
)
