<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSubscription;
use App\Support\TenantContext;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Resident extends Model
{
    use BelongsToSubscription, HasFactory;

    protected $fillable = [
        'family_id', 'neighborhood_id', 'nik', 'name', 'birth_place', 'birth_date',
        'occupation', 'family_role', 'status', 'status_changed_at',
    ];

    protected function casts(): array
    {
        return ['birth_date' => 'date', 'status_changed_at' => 'datetime'];
    }

    public function family(): BelongsTo
    {
        return $this->belongsTo(Family::class);
    }

    public function neighborhood(): BelongsTo
    {
        return $this->belongsTo(Neighborhood::class);
    }

    public function user(): HasOne
    {
        return $this->hasOne(User::class)
            ->where('users.subscription_id', TenantContext::subscriptionId());
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(ResidentStatusHistory::class)->latest('changed_at');
    }
}
