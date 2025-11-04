<?php

declare(strict_types=1);

namespace Media\Default\Module\Actions\Gallery;

use Illuminate\Support\Collection;
use Media\Default\Module\Actions\AbstractAction;
use Media\Default\Module\Actions\Media\UploadMediaAction;
use Media\Default\Module\Data\Gallery\UploadMediaGalleryData;
use Media\Default\Module\Data\Media\UploadMediaData;
use Media\Default\Module\Entities\Contracts\HasMedia;
use Media\Default\Module\Entities\Media;
use Media\Default\Module\Exceptions\Entity\MediaUploadTypeNotImplemented;
use Media\Default\Module\Exceptions\Rule\FileIsTooBig;
use Media\Default\Module\Exceptions\Rule\FileMimeTypeNotAllowed;
use Media\Default\Module\Exceptions\Rule\FileNotFound;
use Media\Default\Module\Exceptions\Rule\FilesNotFound;
use SplFileInfo;
use Storage;
use Symfony\Component\HttpFoundation\File\UploadedFile;

/** @property Collection<Media> $collection */
class UploadMediaGalleryAction extends AbstractAction
{
    private Collection $newMediaList;

    public function __construct(
        public HasMedia $entity,
        public UploadMediaGalleryData $data,
    ) {
        parent::__construct($entity);

        $this->newMediaList = collect();
    }

    public static function byUrls(
        HasMedia $entity,
        string $collectionSlug,
        array $urls,
        ?array $mimeTypes = null,
    ): Collection {
        return (new static($entity, UploadMediaGalleryData::from(array_filter([
            'slug' => $collectionSlug,
            'byUrls' => $urls,
            'mimeTypes' => $mimeTypes,
        ]))))->handle();
    }

    public static function byFiles(
        HasMedia $entity,
        string $collectionSlug,
        array $files,
        ?array $mimeTypes = null,
    ): Collection {
        return (new static($entity, UploadMediaGalleryData::from(array_filter([
            'slug' => $collectionSlug,
            'byFiles' => $files,
            'mimeTypes' => $mimeTypes,
        ]))))->handle();
    }

    public static function byFolder(
        HasMedia $entity,
        string $collectionSlug,
        string $folder,
        ?array $mimeTypes = null,
    ): Collection {
        return (new static($entity, UploadMediaGalleryData::from(array_filter([
            'slug' => $collectionSlug,
            'byFolder' => $folder,
            'mimeTypes' => (! empty($mimeTypes) ? $mimeTypes : null),
        ]))))->handle();
    }

    public function handle(): Collection
    {
        (empty($this->data->byUrls) && empty($this->data->byFiles) && $this->data->byFolder === null) &&
        throw new MediaUploadTypeNotImplemented();

        $this->handleByUrls();
        $this->handleByFiles();
        $this->handleByFolder();

        /*
        try {
            $this->newMediaList->filter()->isEmpty() && throw new FilesNotFound();
        } catch (Throwable $e) {
            dd(
                $this->newMediaList->toArray(),
                $this->data->toArray(),
                $e
            );

            throw $e;
        }
        */
        $this->newMediaList->filter()->isEmpty() && throw new FilesNotFound();

        return $this->newMediaList;
    }

    private function handleByUrls(): void
    {
        if (empty($this->data->byUrls)) {
            return;
        }

        collect($this->data->byUrls)
            ->each(function (string $url): void {
                try {
                    $this->newMediaList->put($url, $this->runAction(['byUrl' => $url]));
                } catch (FileNotFound|FileIsTooBig|FileMimeTypeNotAllowed) {
                    $this->newMediaList->put($url, null);
                }
            });
    }

    private function handleByFiles(): void
    {
        if (empty($this->data->byFiles)) {
            return;
        }

        collect($this->data->byFiles)
            ->each(function (SplFileInfo|UploadedFile $file): void {
                try {
                    $this->newMediaList->put($file->getPathname(), $this->runAction(['byFile' => $file]));
                } catch (FileNotFound|FileIsTooBig|FileMimeTypeNotAllowed) {
                    $this->newMediaList->put($file->getPathname(), null);
                }
            });
    }

    private function handleByFolder(): void
    {
        if ($this->data->byFolder === null) {
            return;
        }

        collect(Storage::disk($this->data->disk)->files($this->data->byFolder))
            ->each(function (string $filePath): void {
                try {
                    $this->newMediaList->put($filePath, $this->runAction(['byFilePath' => $filePath]));
                } catch (FileNotFound|FileIsTooBig|FileMimeTypeNotAllowed) {
                    $this->newMediaList->put($filePath, null);
                }
            });
    }

    private function runAction(array $data): Media
    {
        return (new UploadMediaAction($this->entity, UploadMediaData::from([
            'collection' => $this->data->collection,
            ...$data,
            'disk' => $this->data->disk,
            'mimeTypes' => $this->data->mimeTypes,
        ])))->handle();
    }
}
