@php
    use Http\Project\Module\Http\Responses\PageDefault\Component\Subpage\ComponentSubpagePageResponse;

    /** @var ComponentSubpagePageResponse $page */
@endphp

        <article class="categoryCard">
            <div class="categoryCard-inner">
                <div class="categoryCard-wrap">
                    <div class="categoryCard-images">
                        <div class="categoryCard-no-image">
                            <i class="icon icon-category-no-photo"></i>
                        </div>
                    </div>
                    <a class="categoryCard-title" href="{{ $page->links->self }}">
                        <span>{{ $page->attributes->title }}</span>
                        <i class="icon icon-category-more"></i>
                    </a>
                    <a class="categoryCard-link" href="{{ $page->links->self }}"></a>
                </div>
            </div>
        </article>
