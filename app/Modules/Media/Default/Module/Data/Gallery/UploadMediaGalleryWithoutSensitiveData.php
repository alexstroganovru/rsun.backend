<?php

declare(strict_types=1);

namespace Media\Default\Module\Data\Gallery;

use Media\Default\Module\Data\AbstractData;
use OpenApi\Annotations as OA;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\StringType;
use Symfony\Component\HttpFoundation\File\UploadedFile;

/**
 * @property UploadedFile[] $byFiles
 *
 * @OA\Schema(
 *    schema="UploadMediaGalleryWithoutSensitiveData",
 *
 *    @OA\Property(property="byUrls", type="array", @OA\Items(type="string"), nullable=true),
 *    @OA\Property(property="byFiles", type="array", @OA\Items(type="object"), nullable=true),
 *    @OA\Property(property="byFolder", type="string", nullable=true),
 * )
 */
class UploadMediaGalleryWithoutSensitiveData extends AbstractData
{
    public function __construct(
        #[Nullable, ArrayType('string')]
        public readonly ?array $byUrls = null,
        #[Nullable, ArrayType(UploadedFile::class)]
        public readonly ?array $byFiles = null,
        #[Nullable, StringType]
        public readonly ?string $byFolder = null,
    ) {}
}
