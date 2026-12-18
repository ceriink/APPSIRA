<?php

namespace Tests\Feature;

use App\Models\Family;
use App\Models\Neighborhood;
use App\Models\Resident;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ResidentRegistryTest extends TestCase
{
    use RefreshDatabase;

    public function test_resident_records_are_isolated_between_subscriptions(): void
    {
        $adminA = $this->createTenantAdmin('wilayah-a');
        $adminB = $this->createTenantAdmin('wilayah-b');
        $legacyAdmin = User::factory()->create(['role' => 'admin']);
        $legacyFamily = Family::create([
            'kk_number' => '9999000011112222',
            'address' => 'Alamat lama',
        ]);
        $legacyFamily->residents()->create([
            'nik' => '9999000011112222',
            'name' => 'Penduduk Legacy',
            'status' => 'aktif',
        ]);
        $urlA = 'http://wilayah-a.localhost:8000/admin/residents';
        $urlB = 'http://wilayah-b.localhost:8000/admin/residents';

        $this->actingAs($adminA)->post($urlA, [
            'name' => 'Penduduk Wilayah A',
            'nik' => '1111222233334444',
            'kk_number' => '1111222233334444',
            'address' => 'Alamat wilayah A',
        ])->assertRedirect();

        $this->actingAs($adminB)->post($urlB, [
            'name' => 'Penduduk Wilayah B',
            'nik' => '5555666677778888',
            'kk_number' => '5555666677778888',
            'address' => 'Alamat wilayah B',
        ])->assertRedirect();

        $this->actingAs($adminA)->get($urlA)
            ->assertOk()
            ->assertSee('Penduduk Wilayah A')
            ->assertDontSee('Penduduk Wilayah B')
            ->assertDontSee('Penduduk Legacy');

        $residentBId = Resident::withoutGlobalScopes()
            ->where('name', 'Penduduk Wilayah B')
            ->value('id');
        $this->assertNotNull($residentBId);

        $this->get($urlA.'/'.$residentBId)->assertNotFound();

        $citizenB = User::factory()->create([
            'role' => 'warga',
            'subscription_id' => $adminB->subscription_id,
            'is_verified' => false,
        ]);
        $this->actingAs($adminA)
            ->patch('http://wilayah-a.localhost:8000/admin/user/'.$citizenB->id.'/verify')
            ->assertNotFound();
        $this->assertDatabaseHas('users', [
            'id' => $citizenB->id,
            'is_verified' => false,
        ]);

        $this->actingAs($adminA)
            ->get($urlB)
            ->assertRedirect('http://wilayah-a.localhost:8000/login');

        $this->actingAs($adminB)->get($urlB)
            ->assertOk()
            ->assertSee('Penduduk Wilayah B')
            ->assertDontSee('Penduduk Wilayah A')
            ->assertDontSee('Penduduk Legacy');

        $this->actingAs($legacyAdmin)->get($urlA)->assertNotFound();

        $this->actingAs($legacyAdmin)->get('http://localhost:8000/admin/residents')
            ->assertOk()
            ->assertSee('Penduduk Legacy')
            ->assertDontSee('Penduduk Wilayah A')
            ->assertDontSee('Penduduk Wilayah B');
    }

    public function test_resident_neighborhood_selection_matches_the_registered_territory_type(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $subscription = Subscription::query()->create([
            'user_id' => $admin->id,
            'tenant_slug' => 'rw-demo',
            'tenant_domain' => 'rw-demo.localhost',
            'territory_name' => 'RW Demo 01',
            'territory_type' => 'RW',
            'territory_address' => 'Jl. Merdeka, Desa Makmur',
            'plan' => 'pro',
            'period' => 'monthly',
            'price_amount' => 100000,
            'status' => 'ACTIVE_DEMO',
            'activation_status' => 'ACTIVE_DEMO',
            'activated_at' => now(),
            'expires_at' => now()->addMonth(),
        ]);
        $admin->update(['subscription_id' => $subscription->id]);
        $rt = Neighborhood::create(['type' => 'rt', 'name' => '01']);
        Neighborhood::create(['type' => 'rw', 'name' => '02']);
        Neighborhood::create(['type' => 'perumahan', 'name' => 'Melati']);
        $tenantUrl = 'http://rw-demo.localhost:8000/admin/residents';

        $this->actingAs($admin)
            ->get($tenantUrl.'/create')
            ->assertOk()
            ->assertSee('Lingkungan RW')
            ->assertSee('Pilihan disesuaikan dengan jenis wilayah pendaftaran: RW.')
            ->assertSee('RW Demo 01')
            ->assertDontSee('RT 01')
            ->assertDontSee('Perumahan Melati');

        $rw = Neighborhood::query()->where('type', 'rw')->where('name', 'RW Demo 01')->firstOrFail();
        $residentData = [
            'name' => 'Warga Demo',
            'nik' => '1234567890123456',
            'kk_number' => '6543210987654321',
            'address' => 'Jl. Merdeka No. 1',
        ];

        $this->from($tenantUrl.'/create')
            ->post($tenantUrl, $residentData + ['neighborhood_id' => $rt->id])
            ->assertSessionHasErrors('neighborhood_id');

        $this->post($tenantUrl, $residentData + ['neighborhood_id' => $rw->id])
            ->assertRedirect();

        $this->assertDatabaseHas('residents', [
            'nik' => $residentData['nik'],
            'neighborhood_id' => $rw->id,
        ]);
    }

    private function createTenantAdmin(string $slug): User
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $subscription = Subscription::query()->create([
            'user_id' => $admin->id,
            'tenant_slug' => $slug,
            'tenant_domain' => $slug.'.localhost',
            'territory_name' => strtoupper($slug),
            'territory_type' => 'RT',
            'territory_address' => 'Alamat '.$slug,
            'plan' => 'pro',
            'period' => 'monthly',
            'price_amount' => 100000,
            'status' => 'ACTIVE_DEMO',
            'activation_status' => 'ACTIVE_DEMO',
            'activated_at' => now(),
            'expires_at' => now()->addMonth(),
        ]);
        $admin->update(['subscription_id' => $subscription->id]);

        return $admin;
    }
}
