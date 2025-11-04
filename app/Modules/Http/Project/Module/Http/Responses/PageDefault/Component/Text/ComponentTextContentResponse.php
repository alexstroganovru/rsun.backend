<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\PageDefault\Component\Text;

use Default\Component\Module\Entities\Text\ComponentText;
use Http\Project\Module\Http\Responses\PageDefault\Component\AbstractPageComponentContentResponse;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *    schema="ComponentTextContentResponse",
 *
 *    @OA\Property(property="title", type="string", nullable=true),
 *    @OA\Property(property="text", type="string", nullable=true),
 *    @OA\Property(property="template", type="string", nullable=true),
 * )
 */
class ComponentTextContentResponse extends AbstractPageComponentContentResponse
{
    public function __construct(
        public readonly ?string $title = null,
        public readonly ?string $text = null,

        public readonly ?string $template = null,
    ) {}

    public static function fromEntity(ComponentText $componentText): self
    {
        return self::from([
            'title' => $componentText->title,
            'text' => $componentText->text,

            'template' => $componentText->template,
        ]);
    }
}
