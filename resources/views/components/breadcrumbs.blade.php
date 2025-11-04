@php
    use App\View\Components\Breadcrumbs\BreadcrumbElementData;use Spatie\LaravelData\DataCollection;

    /**
     * @var ?string $previousLink
     * @var DataCollection<BreadcrumbElementData> $breadcrumbs
     */
@endphp

    <section class="breadcrumb">
        <div class="breadcrumb-inner">
<?php ?>@if(isset($breadcrumbs))
            <aside class="breadcrumb-header">
<?php     ?>@if(!empty($previousLink))
                <a class="back" href="{{ $previousLink }}">назад</a>
<?php     ?>@endif
            </aside>
            <nav class="breadcrumb-main">
                <ul>
                    <li>
                        <a href="/" title="На главную"><i class="icon icon-breadcrumb-home"></i></a>
                    </li>
<?php        ?>@foreach($breadcrumbs as $key=>$breadcrumb)
                    <li>
<?php             ?>@if($breadcrumb->href !== null)
                        <a href="{{ $breadcrumb->href }}">{{ $breadcrumb->title }}</a>
<?php             ?>@else
                        <span>{{ $breadcrumb->title }}</span>
<?php             ?>@endif
                    </li>
<?php         ?>@endforeach
                </ul>
            </nav>
<?php ?>@endif
        </div>
    </section>
