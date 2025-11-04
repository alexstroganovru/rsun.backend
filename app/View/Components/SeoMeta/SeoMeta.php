<?php

declare(strict_types=1);

namespace App\View\Components\SeoMeta;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class SeoMeta extends Component
{
    public ?string $title = null;

    public ?string $description = null;

    public ?string $keywords = null;

    public function __construct(?SeoMetaData $seo = null)
    {
        $this->title = $seo?->title;
        $this->description = $seo?->description;
        $this->keywords = $seo?->keywords;
    }

    public function render(): View|Closure|string
    {
        return view('components.seo-meta');
    }
}
