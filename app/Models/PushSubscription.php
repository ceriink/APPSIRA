<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSubscription;
use App\Support\TenantContext;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PushSubscription extends Model
{
    use BelongsToSubscription;

    protected $fillable = ['user_id', 'endpoint', 'endpoint_hash', 'public_key', 'auth_token', 'content_encoding'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class)
            ->where('users.subscription_id', TenantContext::subscriptionId());
    }
}
