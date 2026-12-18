<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSubscription;
use App\Support\TenantContext;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NotificationPreference extends Model
{
    use BelongsToSubscription;

    public const CATEGORIES = [
        'news' => 'Berita dan pengumuman',
        'village_event' => 'Kegiatan desa',
        'dues' => 'Tagihan dan iuran baru',
        'due_reminder' => 'Pengingat jatuh tempo',
        'payment' => 'Konfirmasi pembayaran',
        'letter_status' => 'Status pengajuan surat',
        'complaint_reply' => 'Balasan aspirasi',
        'neighborhood_info' => 'Informasi penting RT/RW',
    ];

    protected $fillable = ['user_id', 'category', 'in_app_enabled', 'push_enabled'];

    protected function casts(): array
    {
        return [
            'in_app_enabled' => 'boolean',
            'push_enabled' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class)
            ->where('users.subscription_id', TenantContext::subscriptionId());
    }
}
