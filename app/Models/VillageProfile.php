<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSubscription;
use Illuminate\Database\Eloquent\Model;

class VillageProfile extends Model
{
    use BelongsToSubscription;

    protected $fillable = [
        'village_name',
        'district',
        'regency',
        'province',
        'address',
        'phone',
        'email',
        'head_name',
        'head_message',
        'history',
        'vision',
        'mission',
        'logo_path',
        'organization_chart_path',
    ];
}
