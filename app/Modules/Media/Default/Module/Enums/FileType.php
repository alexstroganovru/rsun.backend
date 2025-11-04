<?php

declare(strict_types=1);

namespace Media\Default\Module\Enums;

use App\Enums\Contracts\EnumContract;
use Media\Default\Module\Dictionaries\MediaDictionary;
use Media\Default\Module\Exceptions\Rule\FileMimeTypeNotFound;
use Media\Default\Module\Exceptions\Rule\FileMimeTypeSlugNotFound;

enum FileType: string implements EnumContract
{
    case TXT = MediaDictionary::FILE_TXT_EXTENSION;
    case EXE = MediaDictionary::FILE_EXE_EXTENSION;

    case MD = MediaDictionary::FILE_MD_EXTENSION;

    public static function fromSlug(string $slug): self
    {
        return match ($slug) {
            MediaDictionary::FILE_TXT_EXTENSION => self::TXT,
            MediaDictionary::FILE_EXE_EXTENSION => self::EXE,
            MediaDictionary::FILE_MD_EXTENSION => self::MD,
            default => throw FileMimeTypeSlugNotFound::create($slug)
        };
    }

    public function getSlug(): string
    {
        return match ($this) {
            self::TXT => MediaDictionary::FILE_TXT_EXTENSION,
            self::EXE => MediaDictionary::FILE_EXE_MIME_TYPE,
            self::MD => MediaDictionary::FILE_MD_EXTENSION,
            default => throw FileMimeTypeNotFound::create($this->value),
        };
    }

    public function getMimeType(): string
    {
        return match ($this) {
            self::TXT => MediaDictionary::FILE_TXT_MIME_TYPE,
            self::EXE => MediaDictionary::FILE_EXE_MIME_TYPE,
            self::MD => MediaDictionary::FILE_MD_MIME_TYPE,
            default => throw FileMimeTypeNotFound::create($this->value),
        };
    }
}
