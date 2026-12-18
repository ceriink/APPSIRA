<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Subscription extends Model
{
    protected $fillable = [
        'user_id',
        'tenant_slug',
        'tenant_domain',
        'territory_name',
        'territory_type',
        'territory_address',
        'territory_details',
        'plan',
        'period',
        'price_amount',
        'status',
        'activation_status',
        'activated_at',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'price_amount' => 'integer',
            'activated_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function demoTransactions(): HasMany
    {
        return $this->hasMany(SubscriptionDemoTransaction::class);
    }

    public function latestDemoTransaction(): HasOne
    {
        return $this->hasOne(SubscriptionDemoTransaction::class)->latestOfMany();
    }
}
