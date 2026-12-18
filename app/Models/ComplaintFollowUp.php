<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSubscription;
use App\Support\TenantContext;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ComplaintFollowUp extends Model
{
    use BelongsToSubscription;

    protected $fillable = ['complaint_id', 'admin_id', 'status', 'reply'];

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id')
            ->where('users.subscription_id', TenantContext::subscriptionId());
    }
}
