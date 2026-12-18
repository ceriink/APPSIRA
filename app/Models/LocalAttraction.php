<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSubscription;
use Illuminate\Database\Eloquent\Model;

class LocalAttraction extends Model
{
    use BelongsToSubscription;

    protected $fillable = [
        'name',
        'slug',
        'category',
        'location',
        'contact',
        'description',
        'image_path',
        'is_published',
    ];

    protected function casts(): array
    {
        return ['is_published' => 'boolean'];
    }
}
