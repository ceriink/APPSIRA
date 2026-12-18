<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSubscription;
use App\Support\TenantContext;
use Illuminate\Database\Eloquent\Model;

class LetterRequest extends Model
{
    use BelongsToSubscription;

    protected $fillable = [
        'user_id', 'letter_type', 'purpose', 'status', 'official_number', 'rejection_note',
        'verified_at', 'supporting_document_path',
    ];

    protected function casts(): array
    {
        return ['verified_at' => 'datetime'];
    }

    public function user()
    {
        return $this->belongsTo(User::class)
            ->where('users.subscription_id', TenantContext::subscriptionId());
    }
}
