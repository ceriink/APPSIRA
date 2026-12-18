<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSubscription;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class LocalProduct extends Model
{
    use BelongsToSubscription;

    protected $fillable = [
        'user_id',
        'name',
        'slug',
        'owner_name',
        'category',
        'description',
        'price_start',
        'phone',
        'image',
        'is_published',
    ];

    protected static function booted(): void
    {
        static::creating(function (LocalProduct $product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->name) . '-' . Str::lower(Str::random(4));
            }
        });
    }
}
