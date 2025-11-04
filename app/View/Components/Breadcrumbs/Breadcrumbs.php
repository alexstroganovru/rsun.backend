<?php

declare(strict_types=1);

namespace App\View\Components\Breadcrumbs;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Spatie\LaravelData\DataCollection;

class Breadcrumbs extends Component
{
    public ?DataCollection $breadcrumbs = null;

    public ?string $previousLink = null;

    public function __construct(?BreadcrumbData $breadcrumb = null)
    {
        if ($breadcrumb !== null) {
            $this->breadcrumbs = $breadcrumb->breadcrumbs;
            $this->previousLink = $breadcrumb->previousLink;
        }
    }

    public function render(): View|Closure|string
    {
        return view('components.breadcrumbs');
    }
}
