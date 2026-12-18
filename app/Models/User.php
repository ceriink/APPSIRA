<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Support\TenantContext;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'directory_visible' => 'boolean',
            'directory_contact_visible' => 'boolean',
            'directory_photo_visible' => 'boolean',
        ];
    }

    protected $fillable = [
        'nik', 'resident_id', 'subscription_id', 'name', 'email', 'username', 'password', 'phone', 'address', 'role', 'is_verified',
        'directory_visible', 'directory_contact_visible', 'directory_photo_visible', 'directory_photo_path',
    ];

    public function resident(): BelongsTo
    {
        return $this->belongsTo(Resident::class);
    }

    public function adminActivityLogs(): HasMany
    {
        return $this->hasMany(AdminActivityLog::class);
    }

    public function notificationPreferences(): HasMany
    {
        return $this->hasMany(NotificationPreference::class);
    }

    public function pushSubscriptions(): HasMany
    {
        return $this->hasMany(PushSubscription::class);
    }

    public function subscription(): HasOne
    {
        return $this->hasOne(Subscription::class);
    }

    public function tenantSubscription(): BelongsTo
    {
        return $this->belongsTo(Subscription::class);
    }

    public function scopeForCurrentTenant(Builder $query): Builder
    {
        return $query->where('users.subscription_id', TenantContext::subscriptionId());
    }

    // Relasi 1 to Many
    public function letterRequests()
    {
        return $this->hasMany(LetterRequest::class);
    }

    public function complaints()
    {
        return $this->hasMany(Complaint::class);
    }

    public function dues()
    {
        return $this->hasMany(Dues::class);
    }
}
