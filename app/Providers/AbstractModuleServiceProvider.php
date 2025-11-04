<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Database\Eloquent\Relations\Relation;
use Nwidart\Modules\Traits\PathNamespace;

abstract class AbstractModuleServiceProvider extends AbstractServiceProvider
{
    use PathNamespace;

    protected string $name;

    protected string $nameLower;

    /** @var array<class-string> */
    protected array $morphMap = [];

    protected bool $hasMigrations = false;

    public function boot(): void
    {
        ! empty($this->morphMap) && Relation::morphMap(
            collect($this->morphMap)
                ->mapWithKeys(static fn (string $model) => [$model::MORPH_ALIAS => $model])
                ->toArray()
        );

        $this->hasMigrations && $this->loadMigrationsFrom(module_path($this->name, 'database/migrations'));
    }
}
