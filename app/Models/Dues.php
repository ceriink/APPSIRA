<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSubscription;
use App\Support\TenantContext;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Dues extends Model
{
    use BelongsToSubscription, HasFactory;

    protected $guarded = ['id'];

    public function user()
    {
        return $this->belongsTo(User::class)
            ->where('users.subscription_id', TenantContext::subscriptionId());
    }

    public function dueType(): BelongsTo
    {
        return $this->belongsTo(DuesType::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(DuePayment::class)->latest();
    }

    public function latestPayment(): HasOne
    {
        return $this->hasOne(DuePayment::class)->latestOfMany();
    }

    public function cashTransaction(): HasOne
    {
        return $this->hasOne(CashTransaction::class);
    }

    public function getDisplayStatusAttribute(): string
    {
        if ($this->status === 'paid') {
            return 'paid';
        }

        if ($this->status === 'pending') {
            return 'pending';
        }

        return $this->due_date && $this->due_date->lt(today()) ? 'overdue' : 'unpaid';
    }

    protected function casts(): array
    {
        return [
            'due_date' => 'date',
            'payment_date' => 'date',
            'reminder_notified_at' => 'datetime',
            'overdue_notified_at' => 'datetime',
        ];
    }
}
