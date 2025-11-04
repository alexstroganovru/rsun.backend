<?php

declare(strict_types=1);

namespace App\Commands\Database;

use App\Commands\AbstractCommand;
use Artisan;
use Symfony\Component\Console\Input\InputOption;

class MigrateInitCommand extends AbstractCommand
{
    protected $name = 'migrate:init';

    protected $description = 'Initialize the migration of the database.';

    private array $modules = [
        'Url',
        'Seo',

        'Component',
        'Page',

        'Company',

        'Media',
        'MediaImage',

        'Shop',
        'Brand',
        'Category',
        'Product',
        'Coupon',
        'Discount',
        'Basket',

        'Payment',
        'Invoice',

        'Order',

        'Warehouse',
        'WarehouseProduct',

        'Admin',

        'Project',
        'ProjectMenu',
        'ProjectProduct',
    ];

    public function handle(): int
    {
        $seed = (bool) ($this->option('seed') ?? false);

        $this->info('Migrate initialize...');

        if ((bool) ($this->option('wipe') ?? false)) {
            Artisan::call('db:wipe');
            $this->comment('Database cleaned up.');
        }

        Artisan::call('module:migrate', ['module' => 'User']);

        Artisan::call('migrate', ['--path' => '/database/migrations/']);

        collect($this->modules)
            ->each(static fn (string $module) => Artisan::call('module:migrate', ['module' => $module]));

        if ($seed) {
            Artisan::call('module:seed', ['module' => 'User']);

            collect($this->modules)
                ->each(static fn (string $module) => Artisan::call('module:seed', ['module' => $module]));

            Artisan::call('db:seed');
        }

        $this->comment('Migrate initialize successfully.');

        return 0;
    }

    protected function getOptions(): array
    {
        return [
            ['wipe', null, InputOption::VALUE_OPTIONAL, 'Clean up the database', false],
            ['seed', null, InputOption::VALUE_OPTIONAL, 'Indicates if the seed task should be re-run.', false],
        ];
    }
}
