<?php

declare(strict_types=1);

namespace Media\Default\Module\Exceptions\Rule;

use Media\Default\Module\Exceptions\AbstractException;

class FileMimeTypeNotFound extends AbstractException
{
    public static function create(string $mimeType): self
    {
        return new self("'{$mimeType}' - mime-type not implemented");
    }
}
