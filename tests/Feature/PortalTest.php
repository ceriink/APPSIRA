<?php

namespace Tests\Feature;

use App\Models\LocalAttraction;
use App\Models\LocalProduct;
use App\Models\PortalPost;
use App\Models\User;
use App\Models\VillageOfficial;
use App\Models\VillageProfile;
use App\Notifications\PortalPostPublished;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_village_profile_and_public_content(): void
    {
        VillageProfile::create([
            'village_name' => 'Desa Makmur',
            'head_name' => 'Ibu Kepala Desa',
            'history' => 'Sejarah desa',
            'vision' => 'Visi desa',
            'mission' => 'Misi desa',
        ]);
        VillageOfficial::create(['name' => 'Budi', 'position' => 'Sekretaris Desa']);
        PortalPost::create([
            'title' => 'Kegiatan Desa',
            'slug' => 'kegiatan-desa',
            'category' => 'berita',
            'body' => 'Isi berita terbaru',
            'is_published' => true,
            'published_at' => now(),
        ]);
        LocalProduct::create([
            'name' => 'Kopi Desa',
            'slug' => 'kopi-desa',
            'business_name' => 'UMKM Kopi',
            'owner_name' => 'Siti',
            'contact' => '08123456789',
            'description' => 'Kopi lokal pilihan',
            'is_published' => true,
        ]);
        LocalAttraction::create([
            'name' => 'Bukit Hijau',
            'slug' => 'bukit-hijau',
            'description' => 'Wisata alam desa',
            'is_published' => true,
        ]);

        $this->get(route('portal.home'))
            ->assertOk()
            ->assertSee('Desa Makmur')
            ->assertSee('Ibu Kepala Desa')
            ->assertSee('Kegiatan Desa')
            ->assertSee('Kopi Desa')
            ->assertSee('Bukit Hijau');
    }

    public function test_marketing_homepage_displays_pricing_and_requires_package_selection(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Kelola Administrasi Wilayah Jadi Lebih Mudah dengan')
            ->assertSee('SIMDES.')
            ->assertSee('Manajemen Data Warga')
            ->assertSee('Rp50.000')
            ->assertSee('Rp100.000')
            ->assertSee('Rp150.000')
            ->assertSee('Pilih Paket')
            ->assertDontSee('Harga segera diumumkan');

        $this->get(route('subscription.register'))
            ->assertRedirect(route('home').'#harga');
    }

    public function test_existing_village_portal_remains_available_at_its_own_url(): void
    {
        $this->get(route('portal.home'))
            ->assertOk()
            ->assertSee('Perangkat Desa')
            ->assertSee('Profil dan identitas');
    }

    public function test_draft_post_is_not_available_on_public_pages(): void
    {
        PortalPost::create([
            'title' => 'Draft Rahasia',
            'slug' => 'draft-rahasia',
            'category' => 'pengumuman',
            'body' => 'Belum diterbitkan',
            'is_published' => false,
        ]);

        $this->get(route('portal.posts.index'))->assertDontSee('Draft Rahasia');
        $this->get(route('portal.posts.show', 'draft-rahasia'))->assertNotFound();
    }

    public function test_news_page_can_filter_announcements_by_category(): void
    {
        PortalPost::create([
            'title' => 'Berita Warga',
            'slug' => 'berita-warga',
            'category' => 'berita',
            'body' => 'Berita',
            'is_published' => true,
            'published_at' => now(),
        ]);
        PortalPost::create([
            'title' => 'Pengumuman Warga',
            'slug' => 'pengumuman-warga',
            'category' => 'pengumuman',
            'body' => 'Pengumuman',
            'is_published' => true,
            'published_at' => now(),
        ]);

        $this->get(route('portal.posts.index', ['category' => 'pengumuman']))
            ->assertOk()
            ->assertSee('Pengumuman Warga')
            ->assertDontSee('Berita Warga');
    }

    public function test_admin_content_management_pages_render(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));

        foreach ([
            'admin.portal.index',
            'admin.portal.profile.edit',
            'admin.officials.index',
            'admin.officials.create',
            'admin.posts.index',
            'admin.posts.create',
            'admin.products.index',
            'admin.products.create',
            'admin.attractions.index',
            'admin.attractions.create',
        ] as $routeName) {
            $this->get(route($routeName))->assertOk();
        }
    }

    public function test_push_subscription_rejects_non_https_or_untrusted_endpoints(): void
    {
        config([
            'webpush.public_key' => 'test-public-key',
            'webpush.private_key' => 'test-private-key',
        ]);
        $warga = User::factory()->create(['role' => 'warga']);

        $this->actingAs($warga)->post(route('push-subscriptions.store'), [
            'endpoint' => 'http://127.0.0.1/admin',
            'keys' => ['p256dh' => 'public', 'auth' => 'auth'],
        ])->assertSessionHasErrors('endpoint');

        $this->assertDatabaseCount('push_subscriptions', 0);
    }

    public function test_warga_can_register_a_supported_push_subscription(): void
    {
        config([
            'webpush.public_key' => 'test-public-key',
            'webpush.private_key' => 'test-private-key',
        ]);
        $warga = User::factory()->create(['role' => 'warga']);
        $endpoint = 'https://fcm.googleapis.com/fcm/send/test-endpoint';

        $this->actingAs($warga)->post(route('push-subscriptions.store'), [
            'endpoint' => $endpoint,
            'keys' => ['p256dh' => 'test-public-key', 'auth' => 'test-auth-token'],
            'contentEncoding' => 'aes128gcm',
        ])->assertOk();

        $this->assertDatabaseHas('push_subscriptions', [
            'user_id' => $warga->id,
            'endpoint_hash' => hash('sha256', $endpoint),
            'content_encoding' => 'aes128gcm',
        ]);
    }

    public function test_publishing_a_post_creates_in_app_notifications_for_warga(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $warga = User::factory()->create(['role' => 'warga']);

        $this->actingAs($admin)->post(route('admin.posts.store'), [
            'title' => 'Jadwal Pelayanan',
            'category' => 'pengumuman',
            'excerpt' => 'Perubahan jadwal pelayanan minggu ini.',
            'body' => 'Pelayanan dibuka pada hari Senin.',
            'is_published' => '1',
        ])->assertRedirect(route('admin.posts.index'));

        $notification = $warga->notifications()->first();

        $this->assertNotNull($notification);
        $this->assertSame(PortalPostPublished::class, $notification->type);
        $this->assertSame('Jadwal Pelayanan', $notification->data['title']);
        $this->assertSame('pengumuman', $notification->data['category']);
    }

    public function test_warga_can_view_and_mark_portal_notifications_as_read(): void
    {
        $warga = User::factory()->create(['role' => 'warga']);
        $post = PortalPost::create([
            'title' => 'Informasi Warga',
            'slug' => 'informasi-warga',
            'category' => 'berita',
            'body' => 'Isi informasi',
            'is_published' => true,
            'published_at' => now(),
        ]);
        $warga->notify(new PortalPostPublished($post));
        $notification = $warga->notifications()->firstOrFail();

        $this->actingAs($warga)
            ->get(route('portal.notifications.index'))
            ->assertOk()
            ->assertSee('Informasi Warga');

        $this->actingAs($warga)
            ->patch(route('portal.notifications.read', $notification->id))
            ->assertRedirect();

        $this->assertNotNull($notification->fresh()->read_at);
    }
}
