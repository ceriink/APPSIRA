<?php

namespace Tests\Feature;

use App\Jobs\SendWebPushNotification;
use App\Models\Complaint;
use App\Models\Family;
use App\Models\LetterRequest;
use App\Models\Neighborhood;
use App\Models\NotificationPreference;
use App\Models\PushSubscription;
use App\Models\Resident;
use App\Models\User;
use App\Notifications\CitizenUpdate;
use App\Services\NotificationDeliveryService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class NotificationCenterTest extends TestCase
{
    use RefreshDatabase;

    public function test_warga_can_save_per_category_in_app_and_push_preferences(): void
    {
        $warga = User::factory()->create(['role' => 'warga']);
        $preferences = [];
        foreach (array_keys(NotificationPreference::CATEGORIES) as $category) {
            $preferences[$category] = ['in_app' => '1', 'push' => '1'];
        }
        $preferences['news'] = ['in_app' => '0', 'push' => '0'];

        $this->actingAs($warga)
            ->get(route('portal.notifications.preferences.edit'))
            ->assertOk()
            ->assertSee('Persetujuan Web Push');

        $this->put(route('portal.notifications.preferences.update'), ['preferences' => $preferences])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('notification_preferences', [
            'user_id' => $warga->id,
            'category' => 'news',
            'in_app_enabled' => false,
            'push_enabled' => false,
        ]);
    }

    public function test_delivery_respects_channel_preferences_and_sends_push_only_to_subscribed_warga(): void
    {
        Queue::fake();
        config([
            'webpush.public_key' => 'public',
            'webpush.private_key' => 'private',
        ]);
        $warga = User::factory()->create(['role' => 'warga']);
        $warga->notificationPreferences()->create([
            'category' => 'news',
            'in_app_enabled' => false,
            'push_enabled' => true,
        ]);
        PushSubscription::create([
            'user_id' => $warga->id,
            'endpoint' => 'https://fcm.googleapis.com/fcm/send/test',
            'endpoint_hash' => hash('sha256', 'https://fcm.googleapis.com/fcm/send/test'),
            'public_key' => 'subscription-key',
            'auth_token' => 'subscription-token',
        ]);
        $notification = new CitizenUpdate('news', 'Berita baru', 'Informasi penting', route('home'));

        app(NotificationDeliveryService::class)->sendToUser($warga, $notification, 'news', $notification->pushPayload());

        $this->assertDatabaseCount('notifications', 0);
        Queue::assertPushed(SendWebPushNotification::class, fn (SendWebPushNotification $job): bool => $job->userId === $warga->id);

        $warga->notificationPreferences()->update([
            'in_app_enabled' => true,
            'push_enabled' => false,
        ]);
        $warga->refresh();
        app(NotificationDeliveryService::class)->sendToUser($warga, $notification, 'news', $notification->pushPayload());

        $this->assertDatabaseCount('notifications', 1);
        Queue::assertPushed(SendWebPushNotification::class, 1);
    }

    public function test_admin_can_access_notification_center_and_mark_all_notifications_read(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $admin->notify(new CitizenUpdate('payment_review', 'Pemberitahuan internal', 'Ada pembayaran baru.', route('admin.dues.payments.index')));

        $this->actingAs($admin)
            ->get(route('admin.notifications.index'))
            ->assertOk()
            ->assertSee('Pemberitahuan internal');

        $this->patch(route('admin.notifications.read-all'))
            ->assertRedirect();

        $this->assertSame(0, $admin->fresh()->unreadNotifications()->count());
    }

    public function test_letter_status_and_complaint_replies_notify_the_owning_warga(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $warga = User::factory()->create(['role' => 'warga']);
        $letter = LetterRequest::create([
            'user_id' => $warga->id,
            'letter_type' => 'Surat Keterangan Domisili',
            'purpose' => 'Keperluan administrasi',
            'status' => 'waiting',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.letters.update', $letter->id), ['status' => 'verified'])
            ->assertRedirect();

        $this->assertSame('letter_status', $warga->notifications()->firstOrFail()->data['notification_type']);

        $complaint = Complaint::create([
            'user_id' => $warga->id,
            'title' => 'Lampu jalan mati',
            'category' => 'Infrastruktur',
            'description' => 'Lampu di dekat balai tidak menyala.',
            'status' => 'diterima',
        ]);

        $this->patch(route('admin.complaints.update', $complaint->id), [
            'status' => 'diproses',
            'admin_reply' => 'Petugas akan memeriksa hari ini.',
        ])->assertRedirect();

        $this->assertSame(
            'complaint_reply',
            $warga->notifications()->where('data->notification_type', 'complaint_reply')->firstOrFail()->data['notification_type'],
        );
    }

    public function test_published_neighborhood_event_notifies_only_active_residents_in_its_scope(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $rtOne = Neighborhood::create(['type' => 'rt', 'name' => '01']);
        $rtTwo = Neighborhood::create(['type' => 'rt', 'name' => '02']);
        $inScope = $this->createResidentUser('Warga RT 01', '1000000000000001', $rtOne);
        $outOfScope = $this->createResidentUser('Warga RT 02', '1000000000000002', $rtTwo);

        $this->actingAs($admin)->post(route('admin.neighborhood-events.store'), [
            'neighborhood_id' => $rtOne->id,
            'category' => 'security',
            'title' => 'Jadwal ronda',
            'description' => 'Ronda dimulai pukul 21.00.',
            'is_published' => '1',
        ])->assertRedirect();

        $this->assertSame('neighborhood_info', $inScope->notifications()->firstOrFail()->data['notification_type']);
        $this->assertSame(0, $outOfScope->notifications()->count());
    }

    private function createResidentUser(string $name, string $nik, Neighborhood $neighborhood): User
    {
        $family = Family::create(['kk_number' => $nik, 'address' => 'Alamat warga']);
        $resident = Resident::create([
            'family_id' => $family->id,
            'neighborhood_id' => $neighborhood->id,
            'nik' => $nik,
            'name' => $name,
            'family_role' => 'Kepala keluarga',
            'status' => 'aktif',
        ]);

        return User::factory()->create([
            'role' => 'warga',
            'name' => $name,
            'nik' => $nik,
            'resident_id' => $resident->id,
        ]);
    }
}
