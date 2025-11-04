<?php

declare(strict_types=1);

use Illuminate\Http\UploadedFile;
use Media\Default\Module\Entities\Media;
use Media\Default\Module\Exceptions\Rule\FileNotFound;
use Media\Image\Module\Data\Image\UploadImageData;
use Media\Image\Module\Exceptions\ImageMimeTypeNotAllowed;
use Shop\Product\Module\Data\Product\Media\Images\UploadDefaultImageGalleryData;
use Shop\Product\Module\Data\Product\Media\Images\UploadPreviewImageData;
use Shop\Product\Module\Dictionaries\ProductDictionary;
use Shop\Product\Module\Entities\Product;
use Shop\Product\Module\Services\ProductManager;
use Spatie\MediaLibrary\MediaCollections\Models\Media as BaseMedia;
use Symfony\Component\HttpFoundation\Response;

uses(Tests\ModulesTestCase::class)
    ->group('services', 'modules', 'modules-media-image', 'modules-shop', 'module-product', 'module-product-media', 'module-product-media-image');

beforeEach(function (): void {
    $this->product = createProduct();

    $this->productImageService = ProductManager::service($this->product)->media()->image();
});

afterEach(function (): void {
    /** @var Product $product */
    $product = $this->product;

    $product->clearMediaCollection(ProductDictionary::MEDIA_IMAGE_PREVIEW_COLLECTION);
    $product->clearMediaCollection(ProductDictionary::MEDIA_IMAGE_GALLERY_DEFAULT_COLLECTION);

    Storage::disk(ProductDictionary::MEDIA_IMAGE_PREVIEW_DEFAULT_DISK)->deleteDirectory('test');
    Storage::disk(ProductDictionary::MEDIA_IMAGE_GALLERY_DEFAULT_DISK)->deleteDirectory('test');
});

test('successfully get preview image to product', function (): void {
    $media = createJpgMedia($this->product, collection: ProductDictionary::MEDIA_IMAGE_PREVIEW_COLLECTION);

    $productPreviewMedia = $this->productImageService->getPreviewImage();

    expect($productPreviewMedia)->toBeInstanceOf(Media::class)
        ->and($productPreviewMedia->getKey())->toBe($media->getKey());
});

test('successfully upload preview image to product', function (): void {
    $url = 'https://www.google.com/images/branding/googlelogo/2x/googlelogo_light_color_272x92dp.png';
    $file = generateFileByUrlWithFakeHttp($url);

    $media = $this->productImageService->uploadPreviewImage(UploadPreviewImageData::from(['byUrl' => $url]));

    $findMedia = $this->product->getFirstMedia(ProductDictionary::MEDIA_IMAGE_PREVIEW_COLLECTION);

    expect($findMedia)->toBeInstanceOf(BaseMedia::class)
        ->and($media)->toBeInstanceOf(Media::class)
        ->and($findMedia?->getKey())->toBe($media->getKey())
        ->and(File::exists($media->getPath()))->toBeTrue()
        ->and(Storage::disk($media->disk)->exists(mb_substr($media->original_url, 8)))->toBeTrue();

    File::delete($file->getPathname());
});

test('should throw an error when uploading preview image to product byUrl if file mime type not allowed', function (): void {
    $url = 'https://www.google.com/';
    $file = generateFileByUrlWithFakeHttp($url);

    try {
        $this->productImageService->uploadPreviewImage(UploadPreviewImageData::from(['byUrl' => $url]));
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

test('successfully upload preview image to product byFile', function (): void {
    $media = $this->productImageService->uploadPreviewImage(UploadPreviewImageData::from(['byFile' => generateJpgFile()]));

    $findMedia = $this->product->getFirstMedia(ProductDictionary::MEDIA_IMAGE_PREVIEW_COLLECTION);

    expect($findMedia)->toBeInstanceOf(BaseMedia::class)
        ->and($media)->toBeInstanceOf(Media::class)
        ->and($findMedia?->getKey())->toBe($media->getKey())
        ->and(File::exists($media->getPath()))->toBeTrue()
        ->and(Storage::disk($media->disk)->exists(mb_substr($media->original_url, 8)))->toBeTrue();
});

test('should throw an error when uploading preview image to product byFile if file mime type not allowed', function (): void {
    $this->productImageService->uploadPreviewImage(UploadPreviewImageData::from(['byFile' => generateExeFile(clone: false)]));
})
    ->throws(ImageMimeTypeNotAllowed::class);

test('successfully upload preview image to product byFilePath', function (): void {
    $file = generateJpgFileInStorage(fileName: 'product-preview.jpg', disk: ProductDictionary::MEDIA_IMAGE_PREVIEW_DEFAULT_DISK);
    $filePath = str_replace(Storage::disk(ProductDictionary::MEDIA_IMAGE_PREVIEW_DEFAULT_DISK)->path(''), '', $file->getPathname());

    $media = $this->productImageService->uploadPreviewImage(UploadPreviewImageData::from(['byFilePath' => $filePath]));

    $findMedia = $this->product->getFirstMedia(ProductDictionary::MEDIA_IMAGE_PREVIEW_COLLECTION);

    expect($findMedia)->toBeInstanceOf(BaseMedia::class)
        ->and($media)->toBeInstanceOf(Media::class)
        ->and($findMedia?->getKey())->toBe($media->getKey())
        ->and(File::exists($media->getPath()))->toBeTrue()
        ->and(Storage::disk($media->disk)->exists(mb_substr($media->original_url, 8)))->toBeTrue();

    Storage::delete($filePath);
});

test('should throw an error when uploading preview image to product byFilePath if file mime type not allowed', function (): void {
    $file = generateExeFileInStorage(disk: ProductDictionary::MEDIA_IMAGE_PREVIEW_DEFAULT_DISK);
    $filePath = str_replace(Storage::disk(ProductDictionary::MEDIA_IMAGE_PREVIEW_DEFAULT_DISK)->path(''), '', $file->getPathname());

    $this->productImageService->uploadPreviewImage(UploadPreviewImageData::from(['byFilePath' => $filePath]));
})
    ->throws(ImageMimeTypeNotAllowed::class);

test('successfully delete preview image to product', function (): void {
    createJpgMedia($this->product, collection: ProductDictionary::MEDIA_IMAGE_PREVIEW_COLLECTION);

    $this->productImageService->deletePreviewImage();

    $findMedia = $this->product->fresh()?->getFirstMedia(ProductDictionary::MEDIA_IMAGE_PREVIEW_COLLECTION);

    expect($findMedia)->toBeNull();
});

// ---

test('successfully get default image gallery to product', function (): void {
    $gallery = createJpgGallery($this->product, collection: ProductDictionary::MEDIA_IMAGE_GALLERY_DEFAULT_COLLECTION, count: random_int(1, 10));

    $findGallery = $this->productImageService->getDefaultGallery();

    expect($findGallery)->toHaveCount($gallery->count());

    $gallery->each(function (Media $media) use ($findGallery): void {
        $findMedia = $findGallery->firstWhere($media->getKeyName(), $media->getKey());

        expect($media->getKey())->toBe($findMedia->getKey());
    });
});

test('successfully upload default image gallery to entity byUrls', function (): void {
    $urls = [
        'https://www.google.com/images/branding/googlelogo/2x/googlelogo_light_color_272x92dp.png',
        'https://www.google.com/images/branding/googlelogo/2x/googlelogo_dark_color_272x92dp.png',
    ];
    $files = generateFileListByUrlWithFakeHttp($urls);

    $data = UploadDefaultImageGalleryData::from(['byUrls' => $urls]);
    $gallery = $this->productImageService->uploadToDefaultGallery($data);

    $findGallery = $this->product->getMedia(ProductDictionary::MEDIA_IMAGE_GALLERY_DEFAULT_COLLECTION);

    expect($findGallery)->toHaveCount($gallery->count());

    $gallery->each(function (Media $media) use ($findGallery): void {
        $findMedia = $findGallery->firstWhere($media->getKeyName(), $media->getKey());

        expect($media->getKey())->toBe($findMedia->getKey());
    });

    collect($files)->each(fn (UploadedFile $file) => File::delete($file->getPathname()));
});

test('successfully upload default image gallery without not validate file to entity byUrls', function (): void {
    $urls = [
        'https://www.google.com/images/branding/googlelogo/2x/googlelogo_light_color_272x92dp.png',
        'https://www.google.com/images/branding/googlelogo/2x/googlelogo_dark_color_272x92dp.png',
        'https://www.google.com/',
    ];
    $files = generateFileListByUrlWithFakeHttp($urls);

    $data = UploadDefaultImageGalleryData::from(['byUrls' => $urls]);
    $gallery = $this->productImageService->uploadToDefaultGallery($data)->filter();

    $findGallery = $this->product->getMedia(ProductDictionary::MEDIA_IMAGE_GALLERY_DEFAULT_COLLECTION);

    expect($findGallery)->toHaveCount((count($data->byUrls) - 1));

    $gallery->each(function (Media $media) use ($findGallery): void {
        $findMedia = $findGallery->firstWhere($media->getKeyName(), $media->getKey());

        expect($media->getKey())->toBe($findMedia->getKey());
    });

    collect($files)->each(fn (UploadedFile $file) => File::delete($file->getPathname()));
});

test('successfully upload default image gallery to entity byFiles', function (): void {
    $files = [generateJpgFile(), generateJpgFile()];

    $data = UploadDefaultImageGalleryData::from(['byFiles' => $files]);
    $gallery = $this->productImageService->uploadToDefaultGallery($data);

    $findGallery = $this->product->getMedia(ProductDictionary::MEDIA_IMAGE_GALLERY_DEFAULT_COLLECTION);

    expect($findGallery)->toHaveCount($gallery->count());

    $gallery->each(function (Media $media) use ($findGallery): void {
        $findMedia = $findGallery->firstWhere($media->getKeyName(), $media->getKey());

        expect($media->getKey())->toBe($findMedia->getKey());
    });
});

test('successfully upload default image gallery without not validate file to entity byFiles', function (): void {
    $files = [generateJpgFile(), generateExeFile(clone: false), generateJpgFile()];

    $data = UploadDefaultImageGalleryData::from(['byFiles' => $files]);
    $gallery = $this->productImageService->uploadToDefaultGallery($data)->filter();

    $findGallery = $this->product->getMedia(ProductDictionary::MEDIA_IMAGE_GALLERY_DEFAULT_COLLECTION);

    expect($findGallery)->toHaveCount((count($data->byFiles) - 1));

    $gallery->each(function (Media $media) use ($findGallery): void {
        $findMedia = $findGallery->firstWhere($media->getKeyName(), $media->getKey());

        expect($media->getKey())->toBe($findMedia->getKey());
    });
});

test('successfully upload default image gallery to entity byFolder', function (): void {
    Storage::disk(ProductDictionary::MEDIA_IMAGE_GALLERY_DEFAULT_DISK)->deleteDirectory('test');

    generateJpgFileInStorage();
    generateJpgFileInStorage();

    $data = UploadDefaultImageGalleryData::from(['byFolder' => 'test']);
    $gallery = $this->productImageService->uploadToDefaultGallery($data);

    $findGallery = $this->product->getMedia(ProductDictionary::MEDIA_IMAGE_GALLERY_DEFAULT_COLLECTION);

    expect($findGallery)->toHaveCount($gallery->count());

    $gallery->each(function (Media $media) use ($findGallery): void {
        $findMedia = $findGallery->firstWhere($media->getKeyName(), $media->getKey());

        expect($media->getKey())->toBe($findMedia->getKey());
    });
});

test('successfully upload default image gallery without not validate file to entity byFolder', function (): void {
    generateExeFileInStorage();
    generateJpgFileInStorage();
    generateJpgFileInStorage();

    $data = UploadDefaultImageGalleryData::from(['byFolder' => 'test']);
    $gallery = $this->productImageService->uploadToDefaultGallery($data)->filter();

    $findGallery = $this->product->getMedia(ProductDictionary::MEDIA_IMAGE_GALLERY_DEFAULT_COLLECTION);

    expect($findGallery)->toHaveCount(2);

    $gallery->each(function (Media $media) use ($findGallery): void {
        $findMedia = $findGallery->firstWhere($media->getKeyName(), $media->getKey());

        expect($media->getKey())->toBe($findMedia->getKey());
    });
});

test('successfully clear default image gallery to product', function (): void {
    $this->productImageService->clearDefaultGallery();

    $findGallery = $this->product->getMedia(ProductDictionary::MEDIA_IMAGE_GALLERY_DEFAULT_COLLECTION);

    expect($findGallery)->toBeEmpty();
});
