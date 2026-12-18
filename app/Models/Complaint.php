<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSubscription;
use App\Support\TenantContext;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Complaint extends Model
{
    use BelongsToSubscription;

    protected $fillable = ['user_id', 'title', 'description', 'photo', 'status', 'category', 'admin_reply'];

    public function user()
    {
        return $this->belongsTo(User::class)
            ->where('users.subscription_id', TenantContext::subscriptionId());
    }

    public function followUps(): HasMany
    {
        return $this->hasMany(ComplaintFollowUp::class);
    }
}
