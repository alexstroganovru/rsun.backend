<?php

declare(strict_types=1);

namespace Project\Default\Module\Data\Project;

use App\Enums\LanguageEnum;
use OpenApi\Annotations as OA;
use Project\Default\Module\Data\AbstractData;
use Project\Default\Module\Enums\ProjectTemplateEnum;
use Spatie\LaravelData\Attributes\Validation\BooleanType;
use Spatie\LaravelData\Attributes\Validation\Enum;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;

/**
 * @OA\Schema(
 *    schema="CreateProjectData",
 *    required={"title", "domain"},
 *
 *    @OA\Property(property="title", type="string"),
 *    @OA\Property(property="domain", type="string"),
 *    @OA\Property(property="ssl", type="boolean", default=false),
 *    @OA\Property(property="database", type="string", nullable=true),
 *    @OA\Property(property="temlate", ref="#/components/schemas/ProjectTemplateEnum"),
 *    @OA\Property(property="language", ref="#/components/schemas/LanguageEnum"),
 *    @OA\Property(property="slug", type="string", nullable=true),
 * )
 */
final class CreateProjectData extends AbstractData
{
    public function __construct(
        #[Required, StringType]
        public readonly string $title,

        #[Required, StringType]
        public readonly string $domain,

        #[Required, BooleanType]
        public readonly bool $ssl = false,

        #[Nullable, StringType]
        public readonly ?string $database = null,

        #[Nullable, Enum(ProjectTemplateEnum::class)]
        public readonly ProjectTemplateEnum $template = ProjectTemplateEnum::DEFAULT,

        #[Nullable, Enum(LanguageEnum::class)]
        public readonly LanguageEnum $language = LanguageEnum::RU,

        #[Nullable, StringType]
        public readonly ?string $slug = null,
    ) {}
}
