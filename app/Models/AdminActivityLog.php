<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSubscription;
use App\Support\TenantContext;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdminActivityLog extends Model
{
    use BelongsToSubscription;

    protected $fillable = [
        'user_id', 'action', 'method', 'subject_type', 'subject_id', 'status_code',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class)
            ->where('users.subscription_id', TenantContext::subscriptionId());
    }
}
