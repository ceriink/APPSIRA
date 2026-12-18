<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSubscription;
use Illuminate\Database\Eloquent\Model;

class VillageOfficial extends Model
{
    use BelongsToSubscription;

    protected $fillable = ['name', 'position', 'bio', 'photo_path', 'sort_order'];
}
