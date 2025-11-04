<?php

declare(strict_types=1);

use Default\Page\Module\Data\Page\CreatePageData;
use Default\Page\Module\Dictionaries\PageDictionary;
use Default\Page\Module\Exceptions\Entity\Page\PageParentNotFound;
use Default\Url\Module\Dictionaries\UrlDictionary;
use Default\User\Module\Dictionaries\UserDictionary;
use Illuminate\Support\Str;
use Project\Default\Module\Data\Basket\GetProjectBasketData;
use Project\Default\Module\Data\Order\CreateProjectOrderByBasketData;
use Project\Default\Module\Data\Order\GetProjectOrderData;
use Project\Default\Module\Data\Project\ChangeStatusProjectData;
use Project\Default\Module\Data\Project\UpdateProjectData;
use Project\Default\Module\Dictionaries\ProjectDictionary;
use Project\Default\Module\Entities\Project;
use Project\Default\Module\Enums\ProjectStatusEnum;
use Project\Default\Module\Exceptions\Entity\Basket\ProjectBasketNotFound;
use Project\Default\Module\Exceptions\Entity\Order\ProjectOrderNotFound;
use Project\Default\Module\Exceptions\Rule\Project\ProjectCannotBeDeleted;
use Project\Default\Module\Exceptions\Rule\Project\ProjectDisableChange;
use Project\Default\Module\Services\ProjectManager;
use Project\Menu\Module\Data\ProjectMenu\CreateProjectMenuData;
use Project\Menu\Module\Data\ProjectMenu\GetProjectMenuData;
use Project\Menu\Module\Exceptions\Entity\ProjectMenu\ProjectMenuNotFound;
use Project\Product\Module\Data\ProjectProduct\AttachProjectProductData;
use Project\Product\Module\Data\ProjectProduct\CreateProjectProductData;
use Shop\Basket\Module\Entities\Basket;
use Shop\Order\Module\Entities\Order;

uses(Tests\ModulesTestCase::class)
    ->group('services', 'modules', 'modules-project', 'module-project');

beforeEach(function (): void {
    $this->projectEntity = createProject();

    $this->projectService = ProjectManager::service($this->projectEntity);
});

test('successfully update project', function (): void {
    $data = UpdateProjectData::from(makeProjectData());

    $this->projectService->update($data, refresh: true);

    $findProject = $this->projectService->get();

    expect($findProject->title)->toBe($data->title)
        ->and($findProject->domain)->toBe($data->domain)
        ->and($findProject->ssl)->toBe($data->ssl);
});
test('should throw an error when updating project if status not available', function (): void {
    $this->projectEntity->forceFill([
        ProjectDictionary::FIELD_STATUS => fake()->randomElement(ProjectStatusEnum::disableChange()),
    ])->save();
    $this->projectService->refresh();

    $this->projectService->update(UpdateProjectData::from(makeProjectData()));
})
    ->throws(ProjectDisableChange::class);

test('successfully delete project', function (): void {
    $this->projectService->delete();

    $existsProject = Project::query()->whereKey($this->projectEntity->getKey())->exists();

    expect($existsProject)->toBeFalse();
});
test('should throw an error when deleting project if status not available', function (): void {
    $this->projectEntity->forceFill([
        ProjectDictionary::FIELD_STATUS => fake()->randomElement(ProjectStatusEnum::disableChange()),
    ])->save();
    $this->projectService->refresh();

    $this->projectService->delete();
})
    ->throws(ProjectCannotBeDeleted::class);

test('successfully change status project ---> Moved to ChangeStatusProjectActionTest', function (): void {
    $this->projectService
        ->changeStatus(ChangeStatusProjectData::from(['status' => ProjectStatusEnum::ONLINE]));

    expect(true)->toBeTrue();
});

// ---

test('successfully receive menu in project', function (): void {
    $projectMenuFirst = createProjectMenu($this->projectEntity);
    $projectMenuSecond = createProjectMenu($this->projectEntity);

    $findProjectMenuById =
        $this->projectService->getMenu(GetProjectMenuData::from(['menuId' => $projectMenuFirst->getKey()]));

    expect($findProjectMenuById->getKey())->toBe($projectMenuFirst->getKey());

    $findProjectMenuBySlug =
        $this->projectService->getMenu(GetProjectMenuData::from([
            UrlDictionary::FIELD_SLUG => $projectMenuSecond->slug,
        ]));

    expect($findProjectMenuBySlug->getKey())->toBe($projectMenuSecond->getKey());
});
test('should throw an error when receiving menu if the wrong menu ID in project', function (): void {
    $this->projectService->getMenu(GetProjectMenuData::from(['menuId' => Str::uuid()->toString()]));
})
    ->throws(ProjectMenuNotFound::class);
test('should throw an error when receiving menu if the wrong menu slug in project', function (): void {
    $this->projectService->getMenu(GetProjectMenuData::from([UrlDictionary::FIELD_SLUG => Str::random()]));
})
    ->throws(ProjectMenuNotFound::class);

test('successfully add menu to project', function (): void {
    $this->projectService->addMenu(CreateProjectMenuData::from(makeProjectMenuData()));
})
    ->skip('Moved to CreateProjectMenuActionTest');

test('successfully get project menu service and test he methods ---> Moved to ProjectMenuServiceTest', function (): void {
    $this->projectService->menu(createProjectMenu($this->projectEntity));

    expect(true)->toBeTrue();
});

test('successfully add page to project', function (): void {
    $data = CreatePageData::from(makePageData());
    $page = $this->projectService->addPage($data);

    $findPage = $this->projectEntity->page()->whereKey($page->getKey())->first();

    expect($findPage)->not()->toBeNull()
        ->and($findPage->title)->toBe($data->title)
        ->and($findPage->annotation)->toBe($data->annotation);
});
test('should throw an error when adding project page if project status not available', function (): void {
    $this->projectEntity->forceFill([
        ProjectDictionary::FIELD_STATUS => fake()->randomElement(ProjectStatusEnum::disableChange()),
    ])->save();

    $this->projectService->addPage(CreatePageData::from(makePageData()));
})
    ->throws(ProjectDisableChange::class);
test('should throw an error when adding page if to project', function (): void {
    $this->projectService
        ->addPage(CreatePageData::from(makePageData([PageDictionary::FIELD_PARENT_ID => Str::uuid()->toString()])));
})
    ->throws(PageParentNotFound::class);

test('successfully get project page service and test he methods ---> Moved to ProjectPageServiceTest', function (): void {
    $this->projectService->page(createProjectPage($this->projectEntity));

    expect(true)->toBeTrue();
});

test('successfully add product to project', function (): void {
    $this->projectService->addProduct(CreateProjectProductData::from(makeProjectProductData()));
})
    ->skip('Moved to CreateProjectProductActionTest');

test('successfully attach product to project', function (): void {
    $this->projectService->attachProduct(createProduct(), AttachProjectProductData::from([]));
})
    ->skip('Moved to AttachProjectProductActionTest');

test('successfully get project product service and test he methods ---> Moved to ProjectProductServiceTest', function (): void {
    $this->projectService->product(createProjectProduct($this->projectEntity));

    expect(true)->toBeTrue();
});

test('successfully receive basket in project', function (): void {
    $projectBasketFirst = createProjectBasket($this->projectEntity);
    $sessionId = Str::uuid()->toString();
    $projectBasketSecond = createProjectBasket($this->projectEntity, ['sessionId' => $sessionId]);
    $userThird = createUser();
    $projectBasketThird = createProjectBasket($this->projectEntity);
    $projectBasketThird->forceFill([UserDictionary::FIELD_RELATION_ID => $userThird->getKey()])->save();

    $findProjectBasketById =
        $this->projectService->getBasket(GetProjectBasketData::from(['basketId' => $projectBasketFirst->getKey()]));

    expect($findProjectBasketById->getKey())->toBe($projectBasketFirst->getKey());

    $findProjectBasketBySessionId =
        $this->projectService->getBasket(GetProjectBasketData::from(['sessionId' => $sessionId]));

    expect($findProjectBasketBySessionId->getKey())->toBe($projectBasketSecond->getKey());

    $findProjectBasketByUserId =
        $this->projectService->getBasket(GetProjectBasketData::from(['userId' => $userThird->getKey()]));

    expect($findProjectBasketByUserId->getKey())->toBe($projectBasketThird->getKey());
});
test('should throw an error when receiving basket if the wrong basket ID in project ', function (): void {
    $basket = createProjectBasket(createProject());

    $this->projectService->getBasket(GetProjectBasketData::from(['basketId' => $basket->getKey()]));
})
    ->throws(ProjectBasketNotFound::class);
test('should throw an error when receiving basket if the wrong session ID in project ', function (): void {
    $this->projectService->getBasket(GetProjectBasketData::from(['sessionId' => Str::uuid()->toString()]));
})
    ->throws(ProjectBasketNotFound::class)
    ->skip('Because autogenerate if basket not found');
test('should throw an error when receiving basket if the wrong user ID in project ', function (): void {
    $this->projectService->getBasket(GetProjectBasketData::from(['sessionId' => Str::uuid()->toString()]));
})
    ->throws(ProjectBasketNotFound::class)
    ->skip('Because autogenerate if basket not found');

test('successfully create order byBasket in project', function (): void {
    /** @var Basket $basket */
    [$basket] = createFullBasket();
    $data = CreateProjectOrderByBasketData::from(makeOrderData());

    $this->projectService->createOrderByBasket($basket, $data);
})
    ->skip('Moved to CreateOrderByBasketActionTest');

test('successfully get project basket service and test he methods ---> Moved to ProjectBasketServiceTest', function (): void {
    $this->projectService->basket(createProjectBasket($this->projectEntity));

    expect(true)->toBeTrue();
});

test('successfully receive order in project', function (): void {
    $projectOrderFirst = createProjectOrder($this->projectEntity);

    $findProjectOrderById =
        $this->projectService->getOrder(GetProjectOrderData::from(['orderId' => $projectOrderFirst->getKey()]));

    expect($findProjectOrderById->getKey())->toBe($projectOrderFirst->getKey());
});
test('should throw an error when receiving order if the wrong order ID in project ', function (): void {
    $order = createProjectOrder(createProject());

    $this->projectService->getOrder(GetProjectOrderData::from(['orderId' => $order->getKey()]));
})
    ->throws(ProjectOrderNotFound::class);

test('successfully get project order service and test he methods ---> Moved to ProjectOrderServiceTest', function (): void {
    $this->projectService->order(createProjectOrder($this->projectEntity));

    expect(true)->toBeTrue();
});

// ---

function makeProjectData(array $attributes = []): array
{
    return [
        ProjectDictionary::FIELD_TITLE => Arr::get(
            $attributes,
            ProjectDictionary::FIELD_TITLE,
            fake()->unique()->word
        ),

        ProjectDictionary::FIELD_DATABASE => Arr::get($attributes, ProjectDictionary::FIELD_DATABASE),

        ProjectDictionary::FIELD_DOMAIN => Arr::get(
            $attributes,
            ProjectDictionary::FIELD_DOMAIN,
            Str::random(random_int(5, 10)).'_'.now()->timestamp.'.'.fake()->unique()->domainName
        ),
        ProjectDictionary::FIELD_SSL => Arr::get($attributes, ProjectDictionary::FIELD_SSL, fake()->boolean),
    ];
}

function createProject(array $attributes = []): Project
{
    return Project::factory()->create(makeProjectData($attributes))->fresh();
}

function createProjectBasket(Project $project, array $attributes = []): Basket
{
    $basket = createBasket($attributes);

    $project->basketList()->attach($basket);

    return $basket;
}

function createProjectOrder(Project $project, array $attributes = []): Order
{
    $order = createOrder($attributes);

    $project->orderList()->attach($order);

    return $order;
}
