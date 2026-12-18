<?php

namespace Tests\Feature;

use App\Models\Family;
use App\Models\Neighborhood;
use App\Models\NeighborhoodEvent;
use App\Models\Resident;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class NeighborhoodDirectoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_neighborhoods_and_publish_local_information(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $rwResponse = $this->actingAs($admin)->post(route('admin.neighborhoods.store'), [
            'type' => 'rw',
            'name' => '03',
            'address_label' => 'RW 03',
        ])->assertRedirect(route('admin.neighborhoods.index'));
        $rw = Neighborhood::where('name', '03')->firstOrFail();

        $this->post(route('admin.neighborhoods.store'), [
            'type' => 'rt',
            'name' => '01',
            'parent_id' => $rw->id,
        ])->assertRedirect(route('admin.neighborhoods.index'));
        $rt = Neighborhood::where('type', 'rt')->firstOrFail();

        $this->put(route('admin.neighborhoods.update', $rw), [
            'type' => 'perumahan',
            'name' => '03',
        ])->assertSessionHasErrors('type');
        $this->assertSame('rw', $rw->fresh()->type);

        $this->post(route('admin.neighborhood-events.store'), [
            'neighborhood_id' => $rt->id,
            'category' => 'work_schedule',
            'title' => 'Kerja bakti',
            'description' => 'Bersihkan taman bersama.',
            'is_published' => '1',
        ])->assertRedirect(route('admin.neighborhoods.index'));

        $this->assertDatabaseHas('neighborhood_events', [
            'title' => 'Kerja bakti',
            'neighborhood_id' => $rt->id,
            'is_published' => true,
            'created_by' => $admin->id,
        ]);
        $this->assertTrue($rwResponse->isRedirect());
        $this->get(route('admin.neighborhoods.index'))->assertOk()->assertSee('Kerja bakti');
    }

    public function test_directory_shows_only_consented_neighbors_and_never_exposes_sensitive_data_or_unapproved_contacts(): void
    {
        $neighborhood = Neighborhood::create(['type' => 'rt', 'name' => '01']);
        $otherNeighborhood = Neighborhood::create(['type' => 'rt', 'name' => '02']);
        $viewer = $this->createResidentUser('Warga Login', '1111222233334444', $neighborhood, [
            'directory_visible' => false,
        ]);
        $visibleNeighbor = $this->createResidentUser('Tetangga Setuju', '2222333344445555', $neighborhood, [
            'email' => 'tetangga@example.test',
            'phone' => '08123456789',
            'directory_visible' => true,
            'directory_contact_visible' => false,
        ]);
        $this->createResidentUser('Tetangga Luar', '3333444455556666', $otherNeighborhood, [
            'directory_visible' => true,
            'directory_contact_visible' => true,
            'email' => 'luar@example.test',
        ]);
        $this->createResidentUser('Belum Setuju', '4444555566667777', $neighborhood, [
            'directory_visible' => false,
        ]);

        $this->actingAs($viewer)->get(route('warga.directory.index'))
            ->assertOk()
            ->assertSee('Tetangga Setuju')
            ->assertDontSee('Tetangga Luar')
            ->assertDontSee('Belum Setuju')
            ->assertDontSee('tetangga@example.test')
            ->assertDontSee('08123456789')
            ->assertDontSee('2222333344445555')
            ->assertDontSee('2222333344445555')
            ->assertDontSee('Alamat Lengkap Rahasia');

        $this->assertNotNull($visibleNeighbor->resident_id);
    }

    public function test_photo_visibility_requires_same_active_neighborhood_and_explicit_consent(): void
    {
        Storage::fake('local');
        $neighborhood = Neighborhood::create(['type' => 'rt', 'name' => '01']);
        $otherNeighborhood = Neighborhood::create(['type' => 'rt', 'name' => '02']);
        $viewer = $this->createResidentUser('Warga Login', '5555666677778888', $neighborhood);
        $neighbor = $this->createResidentUser('Tetangga', '6666777788889999', $neighborhood, [
            'directory_visible' => true,
            'directory_photo_visible' => true,
            'directory_photo_path' => 'directory-photos/tetangga.jpg',
        ]);
        $outsider = $this->createResidentUser('Warga Luar', '7777888899990000', $otherNeighborhood, [
            'directory_visible' => true,
            'directory_photo_visible' => true,
            'directory_photo_path' => 'directory-photos/luar.jpg',
        ]);
        Storage::disk('local')->put('directory-photos/tetangga.jpg', 'private image');
        Storage::disk('local')->put('directory-photos/luar.jpg', 'private image');

        $this->actingAs($viewer)->get(route('warga.directory.photo', $neighbor))->assertOk();
        $this->get(route('warga.directory.photo', $outsider))->assertNotFound();

        $neighbor->update(['directory_photo_visible' => false]);
        $this->get(route('warga.directory.photo', $neighbor))->assertNotFound();
    }

    public function test_directory_shows_published_environment_information_but_hides_drafts(): void
    {
        $neighborhood = Neighborhood::create(['type' => 'rt', 'name' => '01']);
        $viewer = $this->createResidentUser('Warga Login', '8888999900001111', $neighborhood);
        NeighborhoodEvent::create([
            'neighborhood_id' => $neighborhood->id,
            'category' => 'security',
            'title' => 'Informasi keamanan',
            'description' => 'Jadwal ronda malam.',
            'is_published' => true,
        ]);
        NeighborhoodEvent::create([
            'neighborhood_id' => $neighborhood->id,
            'category' => 'activity',
            'title' => 'Catatan draft',
            'description' => 'Belum diumumkan.',
            'is_published' => false,
        ]);

        $this->actingAs($viewer)->get(route('warga.directory.index'))
            ->assertOk()
            ->assertSee('Informasi keamanan')
            ->assertDontSee('Catatan draft');
    }

    public function test_warga_can_change_directory_consents_and_upload_a_private_profile_photo(): void
    {
        Storage::fake('local');
        $warga = User::factory()->create(['role' => 'warga']);

        $this->actingAs($warga)->put(route('warga.directory.privacy.update'), [
            'phone' => '08123456789',
            'directory_visible' => '1',
            'directory_contact_visible' => '1',
            'directory_photo_visible' => '1',
            'directory_photo' => UploadedFile::fake()->image('profile.jpg'),
        ])->assertRedirect();

        $warga->refresh();
        $this->assertTrue($warga->directory_visible);
        $this->assertTrue($warga->directory_contact_visible);
        $this->assertTrue($warga->directory_photo_visible);
        $this->assertNotNull($warga->directory_photo_path);
        Storage::disk('local')->assertExists($warga->directory_photo_path);

        $this->put(route('warga.directory.privacy.update'), [
            'remove_photo' => '1',
            'directory_photo' => UploadedFile::fake()->image('replacement.jpg'),
        ])->assertSessionHasErrors('remove_photo');
    }

    private function createResidentUser(string $name, string $nik, Neighborhood $neighborhood, array $userAttributes = []): User
    {
        $family = Family::create([
            'kk_number' => $nik,
            'address' => 'Alamat Lengkap Rahasia',
        ]);
        $resident = Resident::create([
            'family_id' => $family->id,
            'neighborhood_id' => $neighborhood->id,
            'nik' => $nik,
            'name' => $name,
            'family_role' => 'Kepala keluarga',
            'status' => 'aktif',
        ]);
        $user = User::factory()->create(array_merge([
            'name' => $name,
            'nik' => $nik,
            'resident_id' => $resident->id,
            'directory_visible' => false,
        ], $userAttributes));

        return $user;
    }
}
