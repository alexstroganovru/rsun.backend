<?php

declare(strict_types=1);

namespace App\Providers;

use App\Support\Macros\CollectionMacros;
use Carbon\CarbonInterval;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Database\Connection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;
use Laravel\Telescope\TelescopeServiceProvider as BaseTelescopeServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->bootMacros();
    }

    public function register(): void
    {
        if (app()->environment('local', 'testing')) {
            if (config('telescope.enabled')) {
                app()->register(BaseTelescopeServiceProvider::class);
                app()->register(TelescopeServiceProvider::class);
            }

            Model::shouldBeStrict();
        } else {
            DB::whenQueryingForLongerThan(
                CarbonInterval::seconds(5), /* TODO: Перенести переменные в config */
                static function (Connection $connection): void {
                    // TODO: NOTY - запрос слишком долго идет к базе
                }
            );

            DB::listen(static function (QueryExecuted $event): void {
                if ($event->time > 100) { /* TODO: Перенести переменные в config */
                    // TODO: NOTY -  длительный запрос к базе;
                    //  $event->time - время запроса
                    //  $event->sql - сам запрос
                    //  $event->bindings - передаваемые данные в запрос
                }
            });

            app(Kernel::class)->whenRequestLifecycleIsLongerThan(
                CarbonInterval::seconds(4), /* TODO: Перенести переменные в config */
                static function (): void {
                    // TODO: NOTY -  долгий ответ
                }
            );
        }
    }

    private function bootMacros(): void
    {
        CollectionMacros::register();
    }
}
