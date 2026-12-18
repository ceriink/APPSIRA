<?php

namespace Tests\Feature;

use App\Models\AdminActivityLog;
use App\Models\Family;
use App\Models\Resident;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminPlatformFoundationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_global_search_supports_category_and_date_filters_without_returning_sensitive_identifiers(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $family = Family::create(['kk_number' => '9999000011112222', 'address' => 'Alamat Rahasia']);
        Resident::create([
            'family_id' => $family->id,
            'nik' => '1234567890123456',
            'name' => 'Warga Contoh',
            'status' => 'aktif',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.search', [
                'q' => 'Warga Contoh',
                'module' => 'residents',
                'category' => 'aktif',
                'from' => now()->toDateString(),
                'to' => now()->toDateString(),
            ]))
            ->assertOk()
            ->assertSee('Warga Contoh')
            ->assertDontSee('1234567890123456')
            ->assertDontSee('9999000011112222')
            ->assertDontSee('Alamat Rahasia');
    }

    public function test_admin_json_search_is_role_protected_and_returns_filtered_results(): void
    {
        $family = Family::create(['kk_number' => '9999000011113333', 'address' => 'Alamat Rahasia']);
        Resident::create([
            'family_id' => $family->id,
            'nik' => '1234567890123457',
            'name' => 'Warga API',
            'status' => 'aktif',
        ]);

        $this->getJson(route('api.v1.admin.search', ['q' => 'Warga API', 'module' => 'residents']))
            ->assertUnauthorized();

        $this->actingAs(User::factory()->create(['role' => 'warga']))
            ->getJson(route('api.v1.admin.search', ['q' => 'Warga API']))
            ->assertForbidden();

        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->getJson(route('api.v1.admin.search', ['q' => 'Warga API', 'module' => 'residents']))
            ->assertOk()
            ->assertJsonPath('meta.count', 1)
            ->assertJsonPath('data.0.title', 'Warga API')
            ->assertJsonMissing(['1234567890123457']);
    }

    public function test_account_api_only_updates_allowed_fields_and_requires_current_password_to_change_password(): void
    {
        $warga = User::factory()->create([
            'role' => 'warga',
            'name' => 'Nama Lama',
            'email' => 'nama-lama@example.test',
            'password' => 'password123',
        ]);

        $this->actingAs($warga)->patchJson(route('api.v1.me.update'), [
            'name' => 'Nama Baru',
            'email' => 'nama-baru@example.test',
            'phone' => '08123456789',
            'role' => 'admin',
        ])->assertOk()
            ->assertJsonPath('data.name', 'Nama Baru')
            ->assertJsonPath('data.role', 'warga')
            ->assertJsonMissingPath('data.password');

        $this->putJson(route('api.v1.me.password'), [
            'current_password' => 'salah',
            'password' => 'password456',
            'password_confirmation' => 'password456',
        ])->assertUnprocessable();

        $this->putJson(route('api.v1.me.password'), [
            'current_password' => 'password123',
            'password' => 'password456',
            'password_confirmation' => 'password456',
        ])->assertOk()->assertJsonPath('message', 'Password berhasil diperbarui.');

        $this->assertTrue(Hash::check('password456', $warga->fresh()->password));
    }

    public function test_admin_mutations_are_logged_without_recording_form_contents(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->post(route('admin.neighborhoods.store'), [
            'type' => 'rw',
            'name' => '99',
            'leader_name' => 'Nama Ketua',
            'leader_contact' => '081200000000',
        ])->assertRedirect(route('admin.neighborhoods.index'));

        $this->assertDatabaseHas('admin_activity_logs', [
            'user_id' => $admin->id,
            'action' => 'admin.neighborhoods.store',
            'method' => 'POST',
            'subject_type' => null,
            'status_code' => 302,
        ]);

        $this->assertSame(1, AdminActivityLog::count());
        $this->assertDatabaseMissing('admin_activity_logs', ['action' => 'Nama Ketua']);
        $this->get(route('admin.activity.index'))
            ->assertOk()
            ->assertSee('admin.neighborhoods.store')
            ->assertSee('Riwayat aktivitas admin');
    }

    public function test_invalid_admin_form_submission_is_not_recorded_as_a_successful_activity(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->from(route('admin.neighborhoods.create'))
            ->post(route('admin.neighborhoods.store'), [
                'type' => 'rt',
                'name' => '01',
            ])
            ->assertRedirect(route('admin.neighborhoods.create'))
            ->assertSessionHasErrors('parent_id');

        $this->assertSame(0, AdminActivityLog::count());
    }
}
