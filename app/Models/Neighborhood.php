<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSubscription;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Neighborhood extends Model
{
    use BelongsToSubscription;

    protected $fillable = [
        'parent_id', 'type', 'name', 'address_label', 'leader_name',
        'leader_contact', 'leader_contact_public', 'description',
    ];

    protected function casts(): array
    {
        return ['leader_contact_public' => 'boolean'];
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    public function residents(): HasMany
    {
        return $this->hasMany(Resident::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(NeighborhoodEvent::class);
    }
}
