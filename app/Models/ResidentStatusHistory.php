<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSubscription;
use App\Support\TenantContext;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ResidentStatusHistory extends Model
{
    use BelongsToSubscription;

    protected $fillable = ['resident_id', 'admin_id', 'from_status', 'to_status', 'changed_at'];

    protected function casts(): array
    {
        return ['changed_at' => 'datetime'];
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id')
            ->where('users.subscription_id', TenantContext::subscriptionId());
    }
}
