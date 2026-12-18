<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    public function test_users_can_authenticate_using_the_login_screen(): void
    {
        $user = User::factory()->create();

        $response = $this->post('/login', [
            'identifier' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_users_can_authenticate_using_their_username(): void
    {
        $user = User::factory()->create(['username' => 'test-user']);

        $this->post('/login', [
            'identifier' => $user->username,
            'password' => 'password',
        ])->assertRedirect(route('dashboard', absolute: false));

        $this->assertAuthenticatedAs($user);
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create();

        $this->post('/login', [
            'identifier' => $user->email,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
    }

    public function test_warga_cannot_access_admin_resident_registry(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'warga']))
            ->get(route('admin.residents.index'))
            ->assertForbidden();
    }

    public function test_admin_can_access_resident_registry(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->get(route('admin.residents.index'))
            ->assertOk();
    }

    public function test_admin_can_change_a_users_role(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $citizen = User::factory()->create(['role' => 'warga']);

        $this->actingAs($admin)
            ->put(route('admin.citizens.update', $citizen), [
                'name' => $citizen->name,
                'email' => $citizen->email,
                'nik' => $citizen->nik,
                'phone' => '081234567890',
                'address' => $citizen->address,
                'role' => 'admin',
            ])
            ->assertRedirect(route('admin.citizens.index'));

        $this->assertDatabaseHas('users', [
            'id' => $citizen->id,
            'role' => 'admin',
        ]);
    }

    public function test_users_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/');
    }
}
