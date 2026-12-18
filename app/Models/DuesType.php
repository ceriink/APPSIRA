<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSubscription;
use App\Support\TenantContext;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DuesType extends Model
{
    use BelongsToSubscription;

    protected $fillable = [
        'created_by', 'name', 'description', 'amount', 'period', 'due_day',
        'due_month', 'target_scope', 'is_active',
    ];

    protected function casts(): array
    {
        return ['amount' => 'integer', 'is_active' => 'boolean'];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by')
            ->where('users.subscription_id', TenantContext::subscriptionId());
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'dues_type_user')
            ->where('users.subscription_id', TenantContext::subscriptionId())
            ->wherePivot('subscription_id', TenantContext::subscriptionId());
    }

    public function dues(): HasMany
    {
        return $this->hasMany(Dues::class);
    }

    public function periodStart(?Carbon $date = null): Carbon
    {
        $date ??= now();

        return match ($this->period) {
            'weekly' => $date->copy()->startOfWeek(Carbon::MONDAY),
            'yearly' => $date->copy()->startOfYear(),
            default => $date->copy()->startOfMonth(),
        };
    }

    public function periodKey(?Carbon $date = null): string
    {
        $start = $this->periodStart($date);

        return match ($this->period) {
            'weekly' => $start->format('o-\WW'),
            'yearly' => $start->format('Y'),
            default => $start->format('Y-m'),
        };
    }

    public function dueDateForPeriod(Carbon $periodStart): Carbon
    {
        return match ($this->period) {
            'weekly' => $periodStart->copy()->addDays($this->due_day - 1),
            'yearly' => Carbon::create($periodStart->year, $this->due_month, $this->due_day)->startOfDay(),
            default => $periodStart->copy()->day($this->due_day),
        };
    }
}
