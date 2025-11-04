<?php

declare(strict_types=1);

namespace Media\Default\Module\Entities\Traits;

use Media\Default\Module\Transformers\SplFileToUploadedFileTransformer;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\FileAdder;
use Spatie\MediaLibrary\MediaCollections\FileAdderFactory;
use SplFileInfo;
use Symfony\Component\HttpFoundation\File\UploadedFile;

trait HasMedia
{
    use InteractsWithMedia;

    public function addMedia(string|SplFileInfo|UploadedFile $file): FileAdder
    {
        $file instanceof SplFileInfo && $file = (new SplFileToUploadedFileTransformer($file))->transform();

        return app(FileAdderFactory::class)->create($this, $file);
    }
}
