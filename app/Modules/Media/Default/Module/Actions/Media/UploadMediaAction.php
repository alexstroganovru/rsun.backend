<?php

declare(strict_types=1);

namespace Media\Default\Module\Actions\Media;

use Media\Default\Module\Actions\AbstractAction;
use Media\Default\Module\Data\Media\UploadMediaData;
use Media\Default\Module\Entities\Contracts\HasMedia;
use Media\Default\Module\Entities\Media;
use Media\Default\Module\Exceptions\Entity\MediaUploadTypeNotImplemented;
use Media\Default\Module\Exceptions\Rule\FileIsTooBig;
use Media\Default\Module\Exceptions\Rule\FileMimeTypeNotAllowed;
use Media\Default\Module\Exceptions\Rule\FileNotFound;
use Spatie\MediaLibrary\MediaCollections\Exceptions\FileDoesNotExist;
use Spatie\MediaLibrary\MediaCollections\Exceptions\FileIsTooBig as BaseFileIsTooBig;
use Spatie\MediaLibrary\MediaCollections\Exceptions\FileUnacceptableForCollection;
use Spatie\MediaLibrary\MediaCollections\Exceptions\MimeTypeNotAllowed;
use Spatie\MediaLibrary\MediaCollections\Exceptions\UnreachableUrl;
use Spatie\MediaLibrary\MediaCollections\FileAdder;
use Storage;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class UploadMediaAction extends AbstractAction
{
    public function __construct(
        public HasMedia $entity,
        public UploadMediaData $data,
    ) {
        parent::__construct($entity);
    }

    public static function byUrl(
        HasMedia $entity,
        string $collectionSlug,
        string $url,
        ?array $mimeTypes = null,
    ): Media {
        return (new static($entity, UploadMediaData::from(array_filter([
            'slug' => $collectionSlug,
            'byUrl' => $url,
            'mimeTypes' => $mimeTypes,
        ]))))->handle();
    }

    public static function byFile(
        HasMedia $entity,
        string $collectionSlug,
        UploadedFile $file,
        ?array $mimeTypes = null,
    ): Media {
        return (new static($entity, UploadMediaData::from(array_filter([
            'slug' => $collectionSlug,
            'byFile' => $file,
            'mimeTypes' => $mimeTypes,
        ]))))->handle();
    }

    public static function byFilePath(
        HasMedia $entity,
        string $collectionSlug,
        string $filePath,
        ?array $mimeTypes = null,
    ): Media {
        return (new static($entity, UploadMediaData::from(array_filter([
            'slug' => $collectionSlug,
            'byFilePath' => $filePath,
            'mimeTypes' => $mimeTypes,
        ]))))->handle();
    }

    public function handle(): Media
    {
        $this->validate();

        try {
            $media = $this->generateConfig()
                ->toMediaCollection($this->data->collection, ($this->data->disk ?? ''));

            return new Media($media->toArray());
        } catch (FileDoesNotExist|UnreachableUrl $e) {
            throw new FileNotFound($e->getMessage(), previous: $e);
        } catch (BaseFileIsTooBig $e) {
            throw new FileIsTooBig($e->getMessage(), previous: $e);
        } catch (FileUnacceptableForCollection $e) {
            throw new FileMimeTypeNotAllowed($e->getMessage(), previous: $e);
        }
    }

    public function validate(): void
    {
        $this->data->byFilePath && ! Storage::disk($this->data->disk)->has($this->data->byFilePath) &&
        throw FileNotFound::create($this->data->byFilePath);

        if (! empty($mimes = $this->data->mimeTypes)) {
            if ($this->data->byFile) {
                $mimeType = $this->data->byFile->getMimeType();
                ! in_array($mimeType, $mimes, true) && throw FileMimeTypeNotAllowed::create($mimeType, $mimes);
            }
            if ($this->data->byFilePath) {
                $mimeType = Storage::mimeType($this->data->byFilePath);
                ! in_array($mimeType, $mimes, true) && throw FileMimeTypeNotAllowed::create($mimeType, $mimes);
            }
        }
    }

    private function generateConfig(): FileAdder
    {
        $config = $this->newConfig();

        if ($this->data->properties) {
            ! empty($this->data->properties->name) && $config->setName($this->data->properties->name);
            ! empty($this->data->properties->fileName) && $config->setFileName($this->data->properties->fileName);
        }

        return $config;
    }

    private function newConfig(): FileAdder
    {
        if ($this->data->byUrl) {
            try {
                return $this->entity->addMediaFromUrl($this->data->byUrl, $this->data->mimeTypes);
            } catch (MimeTypeNotAllowed $e) {
                throw new FileMimeTypeNotAllowed($e->getMessage(), previous: $e);
            }
        }

        if ($this->data->byFile) {
            return $this->entity->addMedia($this->data->byFile);
        }

        if ($this->data->byFilePath) {
            return $this->entity->addMediaFromDisk($this->data->byFilePath, $this->data->disk);
        }

        throw new MediaUploadTypeNotImplemented();
    }
}
