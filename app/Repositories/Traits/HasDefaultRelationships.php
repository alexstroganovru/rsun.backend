<?php

declare(strict_types=1);

namespace App\Repositories\Traits;

trait HasDefaultRelationships
{
    protected function updateRelationships(string|array $relationship = []): array
    {
        if (is_string($relationship)) {
            $relationship = ! str_contains($relationship, ',') ? [$relationship] : explode(',', $relationship);
        }

        $relationship = collect($relationship)->map(static fn (string $element) => mb_trim($element))->all();

        return array_unique(array_merge($relationship, $this->defaultRelationships));
    }
}
