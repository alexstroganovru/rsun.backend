<?php

declare(strict_types=1);

namespace Media\Default\Module\Exceptions\Rule;

use Media\Default\Module\Exceptions\AbstractException;

final class FileNotFound extends AbstractException
{
    public static function create(string $path): self
    {
        return new self("File `{$path}` does not exist");
    }
}
