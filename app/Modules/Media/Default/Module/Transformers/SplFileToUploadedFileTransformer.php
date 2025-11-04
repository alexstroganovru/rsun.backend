<?php

declare(strict_types=1);

namespace Media\Default\Module\Transformers;

use App\Transformers\AbstractTransformer;
use Illuminate\Http\UploadedFile;
use SplFileInfo;
use Symfony\Component\HttpFoundation\File\UploadedFile as SymfonyUploadedFile;

final readonly class SplFileToUploadedFileTransformer extends AbstractTransformer
{
    public function __construct(private SplFileInfo $file) {}

    public function transform(): UploadedFile
    {
        return UploadedFile::createFromBase(new SymfonyUploadedFile(
            path: $this->file->getPathname(),
            originalName: $this->file->getFilename(),
            mimeType: mime_content_type($this->file->getPathname()),
        ), true);
    }
}
