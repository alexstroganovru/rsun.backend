<?php

declare(strict_types=1);

namespace Default\Component\Database\Seeders;

use Default\Component\Module\Dictionaries\ComponentDictionary;
use Default\Component\Module\Entities\Component;
use Default\Component\Module\Enums\ComponentTypeEnum;
use Illuminate\Database\Seeder;

class ComponentDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        collect(ComponentTypeEnum::cases())->each(
            static fn (ComponentTypeEnum $type) => Component::query()
                ->createOrFirst(
                    [ComponentDictionary::FIELD_TYPE => $type],
                    [ComponentDictionary::FIELD_TITLE => $type->getSlug()]
                )
        );
    }
}
