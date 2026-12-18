<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class PortalSlug
{
    /**
     * @param  class-string<Model>  $modelClass
     */
    public static function unique(string $value, string $modelClass, ?int $ignoreId = null): string
    {
        $base = Str::slug($value) ?: 'konten';
        $slug = $base;
        $suffix = 2;

        while ($modelClass::query()
            ->where('slug', $slug)
            ->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))
            ->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }
}
