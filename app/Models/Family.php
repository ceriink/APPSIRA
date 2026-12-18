<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSubscription;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Family extends Model
{
    use BelongsToSubscription, HasFactory;

    protected $fillable = ['kk_number', 'address'];

    public function residents(): HasMany
    {
        return $this->hasMany(Resident::class);
    }
}
