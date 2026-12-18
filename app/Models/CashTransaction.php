<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSubscription;
use App\Support\TenantContext;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CashTransaction extends Model
{
    use BelongsToSubscription;

    protected $fillable = [
        'admin_id', 'dues_id', 'type', 'category', 'amount', 'description',
        'public_note', 'is_public', 'attachment', 'transacted_on',
    ];

    protected function casts(): array
    {
        return ['transacted_on' => 'date', 'amount' => 'integer', 'is_public' => 'boolean'];
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id')
            ->where('users.subscription_id', TenantContext::subscriptionId());
    }

    public function dues(): BelongsTo
    {
        return $this->belongsTo(Dues::class);
    }
}
