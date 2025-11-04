<?php

declare(strict_types=1);

namespace Project\Default\Database\Seeders;

use Arr;
use Illuminate\Database\Seeder;
use Project\Default\Module\Entities\Project;
use Project\Menu\Module\Entities\ProjectMenu;
use Throwable;

class AddDefaultProjectsSeeder extends Seeder
{
    public function run(): void
    {
        try {
            $domains = $this->getData();
        } catch (Throwable $e) {
            report($e);
            $this->command->warn('File domains.json - not found');
            return;
        }

        collect($domains)->each(function (array $projectData): void {
            [$projectData, $menu] = $this->handleData($projectData);

            $project = $this->createProject($projectData);

            ! blank($menu) && $this->addMenu($project, $menu);
        });
    }

    private function getData(): array
    {
        return json_decode(file_get_contents(__DIR__.'/data/domains.json'), true, 512, JSON_THROW_ON_ERROR);
    }

    private function handleData(array $data): array
    {
        $menu = Arr::get($data, 'menu', []);
        unset($data['menu']);

        return [$data, $menu];
    }

    // ---

    private function createProject(array $projectData): Project
    {
        return Project::factory()->create($projectData);
    }

    private function addMenu(Project $project, array $menu): void
    {
        collect($menu)->each(fn (array $menuData): ProjectMenu => $this->createMenu($project, $menuData));
    }

    private function createMenu(Project $project, array $menuData): ProjectMenu
    {
        return $project->menuList()->create($menuData);
    }
}
