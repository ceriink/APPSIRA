<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSubscription;
use App\Support\TenantContext;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NeighborhoodCashTransaction extends Model
{
    use BelongsToSubscription;

    protected $fillable = [
        'admin_id', 'updated_by', 'type', 'category', 'amount', 'description',
        'public_note', 'is_public', 'attachment', 'transacted_on',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'is_public' => 'boolean',
            'transacted_on' => 'date',
        ];
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id')
            ->where('users.subscription_id', TenantContext::subscriptionId());
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by')
            ->where('users.subscription_id', TenantContext::subscriptionId());
    }
}
