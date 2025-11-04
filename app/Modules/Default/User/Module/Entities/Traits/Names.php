<?php

declare(strict_types=1);

namespace Default\User\Module\Entities\Traits;

use Default\User\Module\Dictionaries\UserDictionary;

trait Names
{
    public function initializeNames(): void
    {
        $this->appends[] = UserDictionary::FIELD_FULLNAME;
        $this->appends[] = UserDictionary::FIELD_SLICENAME;
        $this->appends[] = UserDictionary::FIELD_DISPLAYNAME;
    }

    /** @comment full name */
    public function getFullnameAttribute(): string
    {
        return ucwords(implode(' ', array_filter([
            $this->attributes[UserDictionary::FIELD_FIRSTNAME] ?? null,
            $this->attributes[UserDictionary::FIELD_MIDDLENAME] ?? null,
            $this->attributes[UserDictionary::FIELD_LASTNAME] ?? null,
        ])));
    }

    /** @comment slice name */
    public function getSlicenameAttribute(): string
    {
        $names = collect([
            $this->attributes[UserDictionary::FIELD_FIRSTNAME] ?? null,
            $this->attributes[UserDictionary::FIELD_LASTNAME] ?? null,
        ])->filter()->map(static fn ($word): string => mb_substr($word, 0, 1))->toArray();

        return ucwords(implode(' ', array_filter($names)));
    }

    /** @comment display name */
    public function getDisplaynameAttribute(): string
    {
        return ucwords(implode(' ', array_filter([
            $this->attributes[UserDictionary::FIELD_FIRSTNAME] ? mb_substr($this->attributes[UserDictionary::FIELD_FIRSTNAME], 0, 1).'.' : null,
            $this->attributes[UserDictionary::FIELD_LASTNAME] ?? null,
        ])));
    }
}
