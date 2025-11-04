<?php

declare(strict_types=1);

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Media\Default\Module\Entities\Contracts\HasMedia;
use Media\Default\Module\Entities\Media;
use Media\Default\Module\Exceptions\Rule\FileNotFound;
use Media\Image\Module\Data\Gallery\ClearImageGalleryData;
use Media\Image\Module\Data\Gallery\GetImageGalleryData;
use Media\Image\Module\Data\Gallery\UploadImageGalleryData;
use Media\Image\Module\Data\Image\DeleteImageData;
use Media\Image\Module\Data\Image\DeleteImageListData;
use Media\Image\Module\Data\Image\GetImageData;
use Media\Image\Module\Data\Image\UpdateImageData;
use Media\Image\Module\Data\Image\UploadImageData;
use Media\Image\Module\Dictionaries\ImageMediaDictionary;
use Media\Image\Module\Entities\ImageMedia;
use Media\Image\Module\Exceptions\ImageMimeTypeNotAllowed;
use Media\Image\Module\Services\ImageMediaManager;
use Spatie\MediaLibrary\MediaCollections\Models\Media as BaseMedia;
use Symfony\Component\HttpFoundation\Response;

uses(Tests\ModulesTestCase::class)
    ->group('services', 'modules', 'modules-media', 'modules-media-image', 'module-media-image');

beforeEach(function (): void {
    $this->disk = ImageMediaDictionary::DEFAULT_DISK;
    $this->collectionName = ImageMediaDictionary::DEFAULT_IMAGE_COLLECTION;
    $this->entity = createUser();

    $this->mediaService = ImageMediaManager::service($this->entity);
});

afterEach(function (): void {
    $this->entity->clearMediaCollection($this->collectionName);
    Storage::disk($this->disk)->deleteDirectory('test');
});

test('successfully get image to entity byId', function (): void {
    $media = createJpgMedia($this->entity, collection: $this->collectionName);

    $findMedia = $this->mediaService->getImage(GetImageData::from(['imageId' => $media->getKey()]));

    expect($findMedia->getKey())->toBe($media->getKey())
        ->and($findMedia->collection_name)->toBe($this->collectionName);
});

test('successfully get image to entity byCollection', function (): void {
    $media = createJpgMedia($this->entity, collection: $this->collectionName);

    $findMedia = $this->mediaService->getImage(GetImageData::from(['collection' => $this->collectionName]));

    expect($findMedia->getKey())->toBe($media->getKey());
});

test('successfully upload image to entity byUrl', function (): void {
    $url = 'https://www.google.com/images/branding/googlelogo/2x/googlelogo_light_color_272x92dp.png';
    $file = generateFileByUrlWithFakeHttp($url);

    $data = UploadImageData::from(['collection' => $this->collectionName, 'byUrl' => $url]);

    $media = $this->mediaService->uploadImage($data);

    $findMedia = $this->entity->getFirstMedia($this->collectionName);

    expect($findMedia)->toBeInstanceOf(BaseMedia::class)
        ->and($media)->toBeInstanceOf(Media::class)
        ->and($findMedia?->getKey())->toBe($media->getKey())
        ->and(File::exists($media->getPath()))->toBeTrue()
        ->and(Storage::disk($media->disk)->exists(mb_substr($media->original_url, 8)))->toBeTrue();

    File::delete($file->getPathname());
});

test('should throw an error when uploading image byUrl if file mime type not allowed', function (): void {
    $url = 'https://www.google.com/';
    $file = generateFileByUrlWithFakeHttp($url);

    try {
        $this->mediaService->uploadImage(
            UploadImageData::from([
                'collection' => $this->collectionName,
                'byUrl' => $url,
            ]));
    } catch (ImageMimeTypeNotAllowed $e) {
        File::delete($file->getPathname());
        throw $e;
    }
})
    ->throws(ImageMimeTypeNotAllowed::class);

test('should throw an error when uploading image byUrl if url not found', function (): void {
    $url = 'https://www.google.com/images/branding/googlelogo/2x/googlelogo_light_color_272x92dp.png';

    Http::fake([$url => Http::response(null, Response::HTTP_NOT_FOUND)]);

    $this->mediaService->uploadImage(UploadImageData::from(['collection' => $this->collectionName, 'byUrl' => $url]));
})
    ->throws(FileNotFound::class)
    ->skip('Because i\'m not sure how to test this');

test('successfully upload image to entity byFile', function (): void {
    $data = UploadImageData::from(['collection' => $this->collectionName, 'byFile' => generateJpgFile()]);

    $media = $this->mediaService->uploadImage($data);

    $findMedia = $this->entity->getFirstMedia($this->collectionName);

    expect($findMedia)->toBeInstanceOf(BaseMedia::class)
        ->and($media)->toBeInstanceOf(Media::class)
        ->and($findMedia?->getKey())->toBe($media->getKey())
        ->and(File::exists($media->getPath()))->toBeTrue()
        ->and(Storage::disk($media->disk)->exists(mb_substr($media->original_url, 8)))->toBeTrue();
});

test('should throw an error when uploading image byFile if file mime type not allowed', function (): void {
    $this->mediaService->uploadImage(
        UploadImageData::from([
            'collection' => $this->collectionName,
            'byFile' => generateExeFile(clone: false),
        ])
    );
})
    ->throws(ImageMimeTypeNotAllowed::class);

test('successfully upload image to entity byFilePath', function (): void {
    $file = generateJpgFileInStorage(disk: $this->disk);
    $filePath = str_replace(Storage::disk($this->disk)->path(''), '', $file->getPathname());

    $data = UploadImageData::from(['collection' => $this->collectionName, 'byFilePath' => $filePath]);

    $media = $this->mediaService->uploadImage($data);

    $findMedia = $this->entity->getFirstMedia($this->collectionName);

    expect($findMedia)->toBeInstanceOf(BaseMedia::class)
        ->and($media)->toBeInstanceOf(Media::class)
        ->and($findMedia?->getKey())->toBe($media->getKey())
        ->and(File::exists($media->getPath()))->toBeTrue()
        ->and(Storage::disk($media->disk)->exists(mb_substr($media->original_url, 8)))->toBeTrue();

    Storage::delete($filePath);
});

test('should throw an error when uploading image byFilePath if file mime type not allowed', function (): void {
    $file = generateExeFileInStorage(disk: $this->disk);

    $this->mediaService->uploadImage(
        UploadImageData::from([
            'collection' => $this->collectionName,
            'byFilePath' => str_replace(Storage::disk($this->disk)->path(''), '', $file->getPathname()),
        ])
    );
})
    ->throws(ImageMimeTypeNotAllowed::class);

test('should throw an error when uploading image byFilePath if file not found', function (): void {
    $filePath = 'googlelogo_light_color_272x92dp.png';

    $this->mediaService->uploadImage(
        UploadImageData::from([
            'collection' => $this->collectionName,
            'byFilePath' => $filePath,
        ])
    );
})
    ->throws(FileNotFound::class);

test('successfully update image to entity', function (): void {
    createJpgMedia($this->entity, $this->collectionName);

    $data = UpdateImageData::from([]);

    $this->mediaService->updateImage($data);

    $findMedia = $this->entity->getFirstMedia($this->collectionName);
})
    ->skip('Because the attributes is undefined');

test('successfully delete image to entity byId', function (): void {
    $media = createJpgMedia($this->entity, $this->collectionName);

    $this->mediaService->deleteImage(DeleteImageData::from(['imageId' => $media->getKey()]));

    expect($this->entity->fresh()?->getFirstMedia($this->collectionName))->toBeNull();
});

test('successfully delete image to entity byCollection', function (): void {
    createJpgMedia($this->entity, $this->collectionName);

    $this->mediaService->deleteImage(DeleteImageData::from(['collection' => $this->collectionName]));

    expect($this->entity->fresh()?->getFirstMedia($this->collectionName))->toBeNull();
});

test('successfully delete image list to entity', function (): void {
    $mediaFirst = createJpgMedia($this->entity, $this->collectionName);
    $mediaSecond = createJpgMedia($this->entity, $this->collectionName);
    $mediaThird = createJpgMedia($this->entity, $this->collectionName);

    $this->mediaService->deleteImageList(DeleteImageListData::from([
        'imageIdList' => [$mediaFirst->getKey(), $mediaSecond->getKey()],
    ]));

    $gallery = $this->entity->fresh()?->getMedia($this->collectionName);
    $findMediaThird = $gallery->first();

    expect($gallery)->toHaveCount(1)
        ->and($mediaThird->getKey())->toBe($findMediaThird->getKey());
});

// ---

test('successfully get image gallery to entity', function (): void {
    $gallery = createJpgGallery($this->entity, collection: $this->collectionName, count: random_int(1, 10));

    $findGallery = $this->mediaService->getImageGallery(GetImageGalleryData::from(['collection' => $this->collectionName]));

    expect($findGallery)->toHaveCount($gallery->count());

    $gallery->each(function (Media $media) use ($findGallery): void {
        $findMedia = $findGallery->firstWhere($media->getKeyName(), $media->getKey());

        expect($media->getKey())->toBe($findMedia->getKey());
    });
});

test('successfully upload image gallery to entity byUrls', function (): void {
    $urls = [
        'https://www.google.com/images/branding/googlelogo/2x/googlelogo_light_color_272x92dp.png',
        'https://www.google.com/images/branding/googlelogo/2x/googlelogo_dark_color_272x92dp.png',
    ];
    $files = generateFileListByUrlWithFakeHttp($urls);

    $data = UploadImageGalleryData::from(['collection' => $this->collectionName, 'byUrls' => $urls]);
    $gallery = $this->mediaService->uploadImageGallery($data);

    $findGallery = $this->entity->getMedia($this->collectionName);

    expect($findGallery)->toHaveCount($gallery->count());

    $gallery->each(function (ImageMedia $media) use ($findGallery): void {
        $findMedia = $findGallery->firstWhere($media->getKeyName(), $media->getKey());

        expect($media->getKey())->toBe($findMedia->getKey());
    });

    collect($files)->each(fn (UploadedFile $file) => File::delete($file->getPathname()));
});

test('successfully upload image gallery without not validate file to entity byUrls', function (): void {
    $urls = [
        'https://www.google.com/images/branding/googlelogo/2x/googlelogo_light_color_272x92dp.png',
        'https://www.google.com/images/branding/googlelogo/2x/googlelogo_dark_color_272x92dp.png',
        'https://www.google.com/',
    ];
    $files = generateFileListByUrlWithFakeHttp($urls);

    $data = UploadImageGalleryData::from(['collection' => $this->collectionName, 'byUrls' => $urls]);
    $gallery = $this->mediaService->uploadImageGallery($data)->filter();

    $findGallery = $this->entity->getMedia($this->collectionName);

    expect($findGallery)->toHaveCount((count($data->byUrls) - 1));

    $gallery->each(function (ImageMedia $media) use ($findGallery): void {
        $findMedia = $findGallery->firstWhere($media->getKeyName(), $media->getKey());

        expect($media->getKey())->toBe($findMedia->getKey());
    });

    collect($files)->each(fn (UploadedFile $file) => File::delete($file->getPathname()));
});

test('successfully upload image gallery to entity byFiles', function (): void {
    $data = UploadImageGalleryData::from([
        'collection' => $this->collectionName,
        'byFiles' => [
            generateJpgFile(),
            generateJpgFile(),
        ],
    ]);
    $gallery = $this->mediaService->uploadImageGallery($data);

    $findGallery = $this->entity->getMedia($this->collectionName);

    expect($findGallery)->toHaveCount($gallery->count());

    $gallery->each(function (ImageMedia $media) use ($findGallery): void {
        $findMedia = $findGallery->firstWhere($media->getKeyName(), $media->getKey());

        expect($media->getKey())->toBe($findMedia->getKey());
    });
});

test('successfully upload image gallery without not validate file to entity byFiles', function (): void {
    $data = UploadImageGalleryData::from([
        'collection' => $this->collectionName,
        'byFiles' => [
            generateJpgFile(),
            generateExeFile(clone: false),
            generateJpgFile(),
        ],
    ]);
    $gallery = $this->mediaService->uploadImageGallery($data)->filter();

    $findGallery = $this->entity->getMedia($this->collectionName);

    expect($findGallery)->toHaveCount((count($data->byFiles) - 1));

    $gallery->each(function (ImageMedia $media) use ($findGallery): void {
        $findMedia = $findGallery->firstWhere($media->getKeyName(), $media->getKey());

        expect($media->getKey())->toBe($findMedia->getKey());
    });
});

test('successfully upload image gallery to entity byFolder', function (): void {
    Storage::disk($this->disk)->deleteDirectory('test');

    generateJpgFileInStorage();
    generateJpgFileInStorage();

    $data = UploadImageGalleryData::from(['collection' => $this->collectionName, 'byFolder' => 'test']);
    $gallery = $this->mediaService->uploadImageGallery($data);

    $findGallery = $this->entity->getMedia($this->collectionName);

    expect($findGallery)->toHaveCount($gallery->count());

    $gallery->each(function (ImageMedia $media) use ($findGallery): void {
        $findMedia = $findGallery->firstWhere($media->getKeyName(), $media->getKey());

        expect($media->getKey())->toBe($findMedia->getKey());
    });
});

test('successfully upload image gallery without not validate file to entity byFolder', function (): void {
    generateExeFileInStorage();
    generateJpgFileInStorage();
    generateJpgFileInStorage();

    $data = UploadImageGalleryData::from(['collection' => $this->collectionName, 'byFolder' => 'test']);
    $gallery = $this->mediaService->uploadImageGallery($data)->filter();

    $findGallery = $this->entity->getMedia($this->collectionName);

    expect($findGallery)->toHaveCount(2);

    $gallery->each(function (ImageMedia $media) use ($findGallery): void {
        $findMedia = $findGallery->firstWhere($media->getKeyName(), $media->getKey());

        expect($media->getKey())->toBe($findMedia->getKey());
    });
});

test('successfully clear image gallery to entity', function (): void {
    createJpgGallery($this->entity, collection: $this->collectionName, count: 1);

    $this->mediaService->clearImageGallery(ClearImageGalleryData::from(['collection' => $this->collectionName]));

    $findGallery = $this->entity->getMedia($this->collectionName);

    expect($findGallery)->toBeEmpty();
});

function generateImageFile(string $sourceFilename, ?string $fileName = null, bool $clone = true): UploadedFile
{
    return generateFile(
        sourceFilename: $sourceFilename,
        sourceFolder: __DIR__.'/Fixtures/',
        fileName: $fileName,
        clone: $clone
    );
}

// ----

function generateJpgFile(?string $fileName = null, bool $clone = true): UploadedFile
{
    return generateImageFile(sourceFilename: 'image.jpg', fileName: $fileName, clone: $clone);
}

function generateJpgFileInStorage(?string $fileName = null, ?string $disk = null): UploadedFile
{
    return addFileInStorage(file: generateJpgFile($fileName), disk: $disk);
}

function createJpgGallery(HasMedia $entity, string $collection, int $count = 3): Collection
{
    $array = [];

    for ($i = 0; $i < $count; ++$i) {
        $array[] = generateJpgFile();
    }

    return createMediaGalleryWithFiles($entity, $array, $collection);
}

function createJpgMedia(HasMedia $entity, string $collection): Media
{
    return createMediaWithFile($entity, generateJpgFile(), $collection);
}

// ---
