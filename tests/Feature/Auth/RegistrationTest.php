<?php

namespace Tests\Feature\Auth;

use App\Models\Family;
use App\Models\Resident;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register(): void
    {
        $family = Family::create([
            'kk_number' => '1234567890123456',
            'address' => 'Jl. Merdeka',
        ]);
        $resident = Resident::create([
            'family_id' => $family->id,
            'nik' => '1234567890123456',
            'name' => 'Test User',
        ]);

        $response = $this->post('/register', [
            'name' => 'Test User',
            'nik' => $resident->nik,
            'kk_number' => $family->kk_number,
            'email' => 'test@example.com',
            'username' => 'test-user',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'test@example.com',
            'resident_id' => $resident->id,
            'role' => 'warga',
            'is_verified' => true,
        ]);
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_registration_rejects_mismatched_family_number(): void
    {
        $family = Family::create([
            'kk_number' => '1234567890123456',
            'address' => 'Jl. Merdeka',
        ]);
        Resident::create([
            'family_id' => $family->id,
            'nik' => '1234567890123456',
            'name' => 'Test User',
        ]);

        $this->post('/register', [
            'name' => 'Test User',
            'nik' => '1234567890123456',
            'kk_number' => '6543210987654321',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertSessionHasErrors('nik');

        $this->assertGuest();
        $this->assertDatabaseCount('users', 0);
    }

    public function test_resident_cannot_register_a_second_account(): void
    {
        $family = Family::create([
            'kk_number' => '1234567890123456',
            'address' => 'Jl. Merdeka',
        ]);
        $resident = Resident::create([
            'family_id' => $family->id,
            'nik' => '1234567890123456',
            'name' => 'Test User',
        ]);
        User::factory()->create([
            'resident_id' => $resident->id,
            'nik' => $resident->nik,
        ]);

        $this->post('/register', [
            'name' => 'Test User',
            'nik' => $resident->nik,
            'kk_number' => $family->kk_number,
            'email' => 'another@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertSessionHasErrors('nik');
    }

    public function test_admin_can_add_a_resident_to_the_registry(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $account = User::factory()->create(['nik' => '1111222233334444']);

        $this->actingAs($admin)
            ->post(route('admin.residents.store'), [
                'name' => 'Registered Resident',
                'nik' => '1111222233334444',
                'kk_number' => '5555666677778888',
                'address' => 'Jl. Penduduk No. 1',
            ])
            ->assertRedirect(route('admin.residents.index'));

        $this->assertDatabaseHas('residents', [
            'nik' => '1111222233334444',
            'name' => 'Registered Resident',
        ]);
        $this->assertDatabaseHas('families', [
            'kk_number' => '5555666677778888',
        ]);
        $this->assertDatabaseHas('users', [
            'id' => $account->id,
            'resident_id' => Resident::where('nik', '1111222233334444')->value('id'),
        ]);
    }
}
