<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSubscription;
use App\Support\TenantContext;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PortalPost extends Model
{
    use BelongsToSubscription;

    protected $fillable = [
        'author_id',
        'title',
        'slug',
        'category',
        'excerpt',
        'body',
        'image_path',
        'attachment_path',
        'is_published',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id')
            ->where('users.subscription_id', TenantContext::subscriptionId());
    }
}
