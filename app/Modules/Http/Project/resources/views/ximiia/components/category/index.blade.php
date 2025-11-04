@php
    use Http\Project\Module\Http\Responses\PageDefault\Component\PageComponentResponse;
    use Http\Project\Module\Http\Responses\PageDefault\Component\Category\ComponentCategoryContentResponse;

    /** @var PageComponentResponse $component */

    $hasComponent = $component->content instanceof ComponentCategoryContentResponse;
@endphp

@includeWhen(
    $hasComponent,
    'http_project::ximiia.components.category.template.'.($component->content->template ?? 'default'),
    ['component' => $component]
)
@includeUnless($hasComponent, 'http_project::ximiia.components.category.template.productListEmpty')
