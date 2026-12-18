<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSubscription;
use App\Support\TenantContext;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DuePayment extends Model
{
    use BelongsToSubscription;

    protected $fillable = [
        'dues_id', 'user_id', 'verified_by', 'amount', 'proof_path', 'reference',
        'payment_method', 'gateway_reference', 'status', 'admin_note', 'submitted_at', 'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'submitted_at' => 'datetime',
            'verified_at' => 'datetime',
        ];
    }

    public function due(): BelongsTo
    {
        return $this->belongsTo(Dues::class, 'dues_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class)
            ->where('users.subscription_id', TenantContext::subscriptionId());
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by')
            ->where('users.subscription_id', TenantContext::subscriptionId());
    }
}
