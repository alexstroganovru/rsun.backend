<?php

declare(strict_types=1);

namespace Media\Default\Module\Exceptions\Rule;

use Media\Default\Module\Exceptions\AbstractException;

class FileMimeTypeNotAllowed extends AbstractException
{
    public static function create(string $mimeType, array $allowedMimeTypes): self
    {
        $allowedMimeTypesString = implode(', ', $allowedMimeTypes);

        return new self("File has a mime type of {$mimeType}, while only {$allowedMimeTypesString} are allowed");
    }
}
