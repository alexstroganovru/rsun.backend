<?php

declare(strict_types=1);

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Media\Default\Module\Data\Gallery\ClearMediaGalleryData;
use Media\Default\Module\Data\Gallery\GetMediaGalleryData;
use Media\Default\Module\Data\Gallery\UploadMediaGalleryData;
use Media\Default\Module\Data\Media\DeleteMediaData;
use Media\Default\Module\Data\Media\DeleteMediaListData;
use Media\Default\Module\Data\Media\GetMediaData;
use Media\Default\Module\Data\Media\UpdateMediaData;
use Media\Default\Module\Data\Media\UploadMediaData;
use Media\Default\Module\Dictionaries\MediaDictionary;
use Media\Default\Module\Entities\Contracts\HasMedia;
use Media\Default\Module\Entities\Media;
use Media\Default\Module\Enums\FileType;
use Media\Default\Module\Exceptions\Rule\FileMimeTypeNotAllowed;
use Media\Default\Module\Exceptions\Rule\FileNotFound;
use Media\Default\Module\Services\MediaManager;
use Media\Default\Module\Transformers\SplFileToUploadedFileTransformer;
use Media\Image\Module\Dictionaries\ImageMediaDictionary;
use Spatie\MediaLibrary\MediaCollections\Models\Media as BaseMedia;
use Symfony\Component\Finder\Exception\DirectoryNotFoundException;
use Symfony\Component\HttpFoundation\File\Exception\ExtensionFileException;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mime\MimeTypes;

uses(Tests\ModulesTestCase::class)
    ->group('services', 'modules', 'modules-media', 'module-media');

beforeEach(function (): void {
    $this->disk = MediaDictionary::DEFAULT_DISK;
    $this->collectionName = MediaDictionary::DEFAULT_IMAGE_COLLECTION;
    $this->entity = createUser();

    $this->mediaService = MediaManager::service($this->entity);
});

afterEach(function (): void {
    $this->entity->clearMediaCollection($this->collectionName);
    Storage::disk($this->disk)->deleteDirectory('test');
});

test('successfully get media to entity byId', function (): void {
    $media = createTxtMedia($this->entity, $this->collectionName);

    $findMedia = $this->mediaService->getMedia(GetMediaData::from(['mediaId' => $media->getKey()]));

    expect($findMedia->getKey())->toBe($media->getKey())
        ->and($findMedia->collection_name)->toBe($this->collectionName);
});

test('successfully get media to entity byCollection', function (): void {
    $media = createTxtMedia($this->entity, $this->collectionName);

    $findMedia = $this->mediaService->getMedia(GetMediaData::from(['collection' => $this->collectionName]));

    expect($findMedia->getKey())->toBe($media->getKey());
});

test('successfully upload media to entity byUrl', function (): void {
    $url = 'https://www.google.com/images/branding/googlelogo/2x/googlelogo_light_color_272x92dp.png';

    $data = UploadMediaData::from(['collection' => $this->collectionName, 'byUrl' => $url]);

    $media = $this->mediaService->uploadMedia($data);

    $findMedia = $this->entity->getFirstMedia($this->collectionName);

    expect($findMedia)->toBeInstanceOf(BaseMedia::class)
        ->and($media)->toBeInstanceOf(Media::class)
        ->and($findMedia?->getKey())->toBe($media->getKey())
        ->and(File::exists($media->getPath()))->toBeTrue()
        ->and(Storage::disk($media->disk)->exists(mb_substr($media->original_url, 8)))->toBeTrue();
});

test('should throw an error when uploading media byUrl if file mime type not allowed', function (): void {
    $url = 'https://www.google.com/';

    $this->mediaService->uploadMedia(UploadMediaData::from(['collection' => $this->collectionName, 'byUrl' => $url]));
})
    ->throws(FileMimeTypeNotAllowed::class);

test('should throw an error when uploading image byUrl if url not found', function (): void {
    $url = 'https://www.google.com/images/branding/googlelogo/2x/googlelogo_light_color_272x92dp.png';

    Http::fake([$url => Http::response(null, Response::HTTP_NOT_FOUND)]);

    $this->mediaService->uploadMedia(UploadMediaData::from(['collection' => $this->collectionName, 'byUrl' => $url]));
})
    ->throws(FileNotFound::class)
    ->skip('Because i\'m not sure how to test this');

test('successfully upload media to entity byFile', function (): void {
    $data = UploadMediaData::from(['collection' => $this->collectionName, 'byFile' => generateTxtFile()]);

    $media = $this->mediaService->uploadMedia($data);

    $findMedia = $this->entity->getFirstMedia($this->collectionName);

    expect($findMedia)->toBeInstanceOf(BaseMedia::class)
        ->and($media)->toBeInstanceOf(Media::class)
        ->and($findMedia?->getKey())->toBe($media->getKey())
        ->and(File::exists($media->getPath()))->toBeTrue()
        ->and(Storage::disk($media->disk)->exists(mb_substr($media->original_url, 8)))->toBeTrue();
});

test('should throw an error when uploading media byFile if file mime type not allowed', function (): void {
    $this->mediaService->uploadMedia(
        UploadMediaData::from([
            'collection' => $this->collectionName,
            'byFile' => generateExeFile(clone: false),
        ])
    );
})
    ->throws(FileMimeTypeNotAllowed::class);

test('successfully upload media to entity byFilePath', function (): void {
    $file = generateTxtFileInStorage(disk: $this->disk);
    $filePath = str_replace(Storage::disk($this->disk)->path(''), '', $file->getPathname());

    $data = UploadMediaData::from(['collection' => $this->collectionName, 'byFilePath' => $filePath]);

    $media = $this->mediaService->uploadMedia($data);

    $findMedia = $this->entity->getFirstMedia($this->collectionName);

    expect($findMedia)->toBeInstanceOf(BaseMedia::class)
        ->and($media)->toBeInstanceOf(Media::class)
        ->and($findMedia?->getKey())->toBe($media->getKey())
        ->and(File::exists($media->getPath()))->toBeTrue()
        ->and(Storage::disk($media->disk)->exists(mb_substr($media->original_url, 8)))->toBeTrue();

    Storage::delete($filePath);
});

test('should throw an error when uploading media byFilePath if file mime type not allowed', function (): void {
    $file = generateExeFileInStorage(disk: $this->disk);

    $this->mediaService->uploadMedia(
        UploadMediaData::from([
            'collection' => $this->collectionName,
            'byFilePath' => str_replace(Storage::disk($this->disk)->path(''), '', $file->getPathname()),
        ])
    );
})
    ->throws(FileMimeTypeNotAllowed::class);

test('should throw an error when uploading media byFilePath if file not found', function (): void {
    $filePath = 'googlelogo_light_color_272x92dp.png';

    $this->mediaService->uploadMedia(
        UploadMediaData::from([
            'collection' => $this->collectionName,
            'byFilePath' => $filePath,
        ])
    );
})
    ->throws(FileNotFound::class);

test('successfully update media to entity', function (): void {
    createTxtMedia($this->entity, $this->collectionName);

    $data = UpdateMediaData::from([]);

    $this->mediaService->updateMedia($data);

    $findMedia = $this->entity->getFirstMedia($this->collectionName);
})
    ->skip('Because the attributes is undefined');

test('successfully delete media to entity byId', function (): void {
    $media = createTxtMedia($this->entity, $this->collectionName);

    $this->mediaService->deleteMedia(DeleteMediaData::from(['mediaId' => $media->getKey()]));

    expect($this->entity->fresh()?->getFirstMedia($this->collectionName))->toBeNull();
});

test('successfully delete media to entity byCollection', function (): void {
    createTxtMedia($this->entity, $this->collectionName);

    $this->mediaService->deleteMedia(DeleteMediaData::from(['collection' => $this->collectionName]));

    expect($this->entity->fresh()?->getFirstMedia($this->collectionName))->toBeNull();
});

test('successfully delete media list to entity', function (): void {
    $mediaFirst = createTxtMedia($this->entity, $this->collectionName);
    $mediaSecond = createTxtMedia($this->entity, $this->collectionName);
    $mediaThird = createTxtMedia($this->entity, $this->collectionName);

    $this->mediaService->deleteMediaList(DeleteMediaListData::from([
        'mediaIdList' => [$mediaFirst->getKey(), $mediaSecond->getKey()],
    ]));

    $gallery = $this->entity->fresh()?->getMedia($this->collectionName);
    $findMediaThird = $gallery->first();

    expect($gallery)->toHaveCount(1)
        ->and($mediaThird->getKey())->toBe($findMediaThird->getKey());
});

// ---

test('successfully get media gallery to entity bySlug', function (): void {
    $gallery = createTxtGallery($this->entity, collection: $this->collectionName, count: random_int(1, 10));

    $findGallery = $this->mediaService->getMediaGallery(GetMediaGalleryData::from(['collection' => $this->collectionName]));

    expect($findGallery)->toHaveCount($gallery->count());

    $gallery->each(function (Media $media) use ($findGallery): void {
        $findMedia = $findGallery->firstWhere($media->getKeyName(), $media->getKey());

        expect($media->getKey())->toBe($findMedia->getKey());
    });
});

test('successfully upload media gallery to entity byUrls', function (): void {
    $urls = [
        'https://www.google.com/images/branding/googlelogo/2x/googlelogo_light_color_272x92dp.png',
        'https://www.google.com/images/branding/googlelogo/2x/googlelogo_dark_color_272x92dp.png',
    ];
    $files = generateFileListByUrlWithFakeHttp($urls);
    $data = UploadMediaGalleryData::from(['collection' => $this->collectionName, 'byUrls' => $urls]);

    $gallery = $this->mediaService->uploadMediaGallery($data);

    $findGallery = $this->entity->getMedia($this->collectionName);

    expect($findGallery)->toHaveCount($gallery->count());

    $gallery->each(function (Media $media) use ($findGallery): void {
        $findMedia = $findGallery->firstWhere($media->getKeyName(), $media->getKey());

        expect($media->getKey())->toBe($findMedia->getKey());
    });

    collect($files)->each(fn (UploadedFile $file) => File::delete($file->getPathname()));
});

test('successfully upload media gallery without not validate file to entity byUrls', function (): void {
    $urls = [
        'https://www.google.com/images/branding/googlelogo/2x/googlelogo_light_color_272x92dp.png',
        'https://www.google.com/images/branding/googlelogo/2x/googlelogo_dark_color_272x92dp.png',
        'https://www.google.com/',
    ];
    $files = generateFileListByUrlWithFakeHttp($urls);
    $data = UploadMediaGalleryData::from(['collection' => $this->collectionName, 'byUrls' => $urls]);

    $gallery = $this->mediaService->uploadMediaGallery($data)->filter();

    $findGallery = $this->entity->getMedia($this->collectionName);

    expect($findGallery)->toHaveCount((count($data->byUrls) - 1));

    $gallery->each(function (Media $media) use ($findGallery): void {
        $findMedia = $findGallery->firstWhere($media->getKeyName(), $media->getKey());

        expect($media->getKey())->toBe($findMedia->getKey());
    });

    collect($files)->each(fn (UploadedFile $file) => File::delete($file->getPathname()));
});

test('successfully upload media gallery to entity byFiles', function (): void {
    $files = [generateTxtFile(), generateTxtFile()];
    $data = UploadMediaGalleryData::from(['collection' => $this->collectionName, 'byFiles' => $files]);

    $gallery = $this->mediaService->uploadMediaGallery($data);

    $findGallery = $this->entity->getMedia($this->collectionName);

    expect($findGallery)->toHaveCount($gallery->count());

    $gallery->each(function (Media $media) use ($findGallery): void {
        $findMedia = $findGallery->firstWhere($media->getKeyName(), $media->getKey());

        expect($media->getKey())->toBe($findMedia->getKey());
    });
});

test('successfully upload media gallery without not validate file to entity byFiles', function (): void {
    $files = [generateTxtFile(), generateExeFile(clone: false), generateTxtFile()];
    $data = UploadMediaGalleryData::from(['collection' => $this->collectionName, 'byFiles' => $files]);

    $gallery = $this->mediaService->uploadMediaGallery($data)->filter();

    $findGallery = $this->entity->getMedia($this->collectionName);

    expect($findGallery)->toHaveCount((count($data->byFiles) - 1));

    $gallery->each(function (Media $media) use ($findGallery): void {
        $findMedia = $findGallery->firstWhere($media->getKeyName(), $media->getKey());

        expect($media->getKey())->toBe($findMedia->getKey());
    });
});

test('successfully upload media gallery to entity byFolder', function (): void {
    Storage::disk($this->disk)->deleteDirectory('test');

    generateTxtFileInStorage();
    generateTxtFileInStorage();

    $data = UploadMediaGalleryData::from(['collection' => $this->collectionName, 'byFolder' => 'test']);

    $gallery = $this->mediaService->uploadMediaGallery($data)->filter();

    $findGallery = $this->entity->getMedia($this->collectionName);

    expect($findGallery)->toHaveCount($gallery->count());

    $gallery->each(function (Media $media) use ($findGallery): void {
        $findMedia = $findGallery->firstWhere($media->getKeyName(), $media->getKey());

        expect($media->getKey())->toBe($findMedia->getKey());
    });
});

test('successfully upload media gallery without not validate file to entity byFolder', function (): void {
    generateExeFileInStorage();
    generateTxtFileInStorage();
    generateTxtFileInStorage();

    $data = UploadMediaGalleryData::from(['collection' => $this->collectionName, 'byFolder' => 'test']);

    $gallery = $this->mediaService->uploadMediaGallery($data)->filter();

    $findGallery = $this->entity->getMedia($this->collectionName);

    expect($findGallery)->toHaveCount(2);

    $gallery->each(function (Media $media) use ($findGallery): void {
        $findMedia = $findGallery->firstWhere($media->getKeyName(), $media->getKey());

        expect($media->getKey())->toBe($findMedia->getKey());
    });
});

test('successfully clear media gallery to entity', function (): void {
    createTxtGallery($this->entity, collection: $this->collectionName, count: 1);

    $this->mediaService->clearMediaGallery(ClearMediaGalleryData::from(['collection' => $this->collectionName]));

    $findGallery = $this->entity->getMedia($this->collectionName);

    expect($findGallery)->toBeEmpty();
});

function generateFile(
    string $sourceFilename,
    ?string $sourceFolder = null,
    ?string $fileName = null,
    bool $clone = true,
): UploadedFile {
    $sourceFolder ??= __DIR__.'/Fixtures/';

    try {
        $files = File::files($sourceFolder);
    } catch (DirectoryNotFoundException) {
        return generateFakeFile(sourceFileName: $sourceFilename, fileName: $fileName);
    }

    $file = null;
    foreach ($files as $item) {
        if ($item->getFilename() === $sourceFilename) {
            $file = $item;
            break;
        }
    }

    if ($file === null) {
        return generateFakeFile(sourceFileName: $sourceFilename, fileName: $fileName);
    }

    if (! $clone) {
        return (new SplFileToUploadedFileTransformer(new SplFileInfo($file->getPathname())))->transform();
    }

    $fileName ??= sprintf('%s_%s', str(Str::random(5))->slug()->toString(), $sourceFilename);

    $folderNew = $sourceFolder.'temp/';
    $filePathNew = $folderNew.$fileName;

    ! File::isDirectory($folderNew) && File::makeDirectory($folderNew, recursive: true);

    File::copy($file->getPathname(), $filePathNew);

    return (new SplFileToUploadedFileTransformer(new SplFileInfo($filePathNew)))->transform();
}

function generateFakeFile(string $sourceFileName, ?string $fileName = null): UploadedFile
{
    $mimeTypes = MimeTypes::getDefault()->getMimeTypes(pathinfo($sourceFileName, PATHINFO_EXTENSION));
    $mimeType = ($mimeTypes[0] ?? null);

    $fileName ??= sprintf('%s_%s', str(Str::random(5))->slug()->toString(), $sourceFileName);

    if ($mimeType && in_array($mimeType, ImageMediaDictionary::UPLOAD_MIME_TYPES, true)) {
        return UploadedFile::fake()->image($fileName, 2000, 2000)->size(1024);
    }

    return UploadedFile::fake()->create($fileName, 1024, mimeType: ($mimeTypes[0] ?? null));
}

function addFileInStorage(UploadedFile $file, ?string $disk = null): UploadedFile
{
    $folder = 'test';

    Storage::disk($disk)->putFileAs($folder, $file, $file->getClientOriginalName());
    File::delete($file->getPathname());

    $filePath = null;
    foreach (Storage::disk($disk)->files($folder) as $fileInFolder) {
        if ($fileInFolder === ($folder.'/'.$file->getClientOriginalName())) {
            $filePath = $fileInFolder;
            break;
        }
    }

    ! $filePath && throw new Exception('File not found: '.$filePath);

    return (new SplFileToUploadedFileTransformer(new SplFileInfo(Storage::disk($disk)->path($filePath))))->transform();
}

// ---

function createMediaWithFile(HasMedia $entity, UploadedFile $file, string $collection): Media
{
    return new Media(
        $entity->addMedia($file)
            ->toMediaCollection($collection)
            ->toArray()
    );
}

/**
 * @param  UploadedFile[]  $files
 * @return Collection<Media>
 */
function createMediaGalleryWithFiles(HasMedia $entity, array $files, string $collection): Collection
{
    $collect = collect();

    foreach ($files as $file) {
        $collect->add(createMediaWithFile($entity, $file, $collection));
    }

    return $collect;
}

// ---

function generateFileByUrl(string $url): UploadedFile
{
    $fileName = basename($url);
    $fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);

    $mimeTypes = MimeTypes::getDefault()->getMimeTypes($fileExtension);
    $mimeType = ($mimeTypes[0] ?? MediaDictionary::FILE_TXT_MIME_TYPE);

    if (in_array($mimeType, ImageMediaDictionary::UPLOAD_MIME_TYPES, true)) {
        $file = match ($mimeType) {
            default => generateJpgFile(fileName: $fileName),
        };
    } elseif (in_array($mimeType, MediaDictionary::UPLOAD_MIME_TYPES, true)) {
        $file = match ($mimeType) {
            FileType::TXT => generateTxtFile(fileName: $fileName),
            FileType::EXE => generateExeFile(fileName: $fileName),
            default => throw new ExtensionFileException('File name: '.$fileName),
        };
    }

    ! isset($file) && $file = generateHtmlFile(fileName: $fileName);

    return $file;
}

/**
 * @param  string[]  $urls
 * @return UploadedFile[]
 */
function generateFileListByUrl(array $urls): array
{
    $files = [];

    foreach ($urls as $url) {
        $files[] = generateFileByUrl($url);
    }

    return $files;
}

function generateFileByUrlWithFakeHttp(string $url): UploadedFile
{
    return generateFileListByUrlWithFakeHttp([$url])[0];
}

/**
 * @param  string[]  $urls
 * @return UploadedFile[]
 */
function generateFileListByUrlWithFakeHttp(array $urls): array
{
    $files = generateFileListByUrl($urls);

    Http::fake(
        collect($urls)
            ->mapWithKeys(static function (string $url, int $key) use ($files) {
                $file = $files[$key];
                return [$url => Http::response($file->getContent(), headers: ['Content-Type' => $file->getMimeType()])];
            })
            ->toArray()
    );

    return $files;
}

// ----

function generateTxtFile(?string $fileName = null, bool $clone = true): UploadedFile
{
    return generateFile(sourceFilename: 'text.txt', fileName: $fileName, clone: $clone);
}

function generateTxtFileInStorage(?string $fileName = null, ?string $disk = null): UploadedFile
{
    return addFileInStorage(file: generateTxtFile(fileName: $fileName), disk: $disk);
}

function createTxtGallery(HasMedia $entity, string $collection, int $count = 3): Collection
{
    $array = [];

    for ($i = 0; $i < $count; ++$i) {
        $array[] = generateTxtFile();
    }

    return createMediaGalleryWithFiles($entity, $array, $collection);
}

function createTxtMedia(HasMedia $entity, string $collection): Media
{
    return createMediaWithFile($entity, generateTxtFile(), $collection);
}

// ---

function generateExeFile(?string $fileName = null, bool $clone = true): UploadedFile
{
    return generateFile(sourceFilename: 'app.exe', fileName: $fileName, clone: $clone);
}

function generateExeFileInStorage(?string $fileName = null, ?string $disk = null): UploadedFile
{
    return addFileInStorage(file: generateExeFile($fileName), disk: $disk);
}

// ---

function generateHtmlFile(?string $fileName = null, bool $clone = true): UploadedFile
{
    return generateFile(sourceFilename: 'index.html', fileName: $fileName, clone: $clone);
}
