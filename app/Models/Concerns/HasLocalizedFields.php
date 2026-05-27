<?php

namespace App\Models\Concerns;

trait HasLocalizedFields
{
    public function localized(string $field, ?string $locale = null): mixed
    {
        $locale ??= app()->getLocale();

        $candidates = collect([
            "{$field}_{$locale}",
            "{$field}_fi",
            "{$field}_en",
            $field,
        ])->unique()->values();

        foreach ($candidates as $candidate) {
            $value = $this->getAttribute($candidate);

            if (filled($value)) {
                return $value;
            }
        }

        return $this->getAttribute($field);
    }

    public function localizedArray(string $field, ?string $locale = null): array
    {
        $value = $this->localized($field, $locale);

        if (blank($value)) {
            return [];
        }

        if (is_array($value)) {
            return array_values(array_filter($value, fn ($item) => filled($item)));
        }

        if ($value instanceof \Traversable) {
            return array_values(array_filter(iterator_to_array($value), fn ($item) => filled($item)));
        }

        return [];
    }
}
