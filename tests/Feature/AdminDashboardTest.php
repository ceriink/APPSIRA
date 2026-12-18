<?php

namespace Tests\Feature;

use App\Models\CashTransaction;
use App\Models\Complaint;
use App\Models\Dues;
use App\Models\Family;
use App\Models\LetterRequest;
use App\Models\PortalPost;
use App\Models\Resident;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_shows_live_population_service_cash_and_dues_statistics(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $warga = User::factory()->create(['role' => 'warga']);
        $family = Family::create(['kk_number' => '1234567890123456', 'address' => 'Jalan Desa']);
        Resident::create([
            'family_id' => $family->id,
            'nik' => '3210987654321098',
            'name' => 'Penduduk Aktif',
            'status' => 'aktif',
        ]);
        LetterRequest::create([
            'user_id' => $warga->id,
            'letter_type' => 'Domisili',
            'purpose' => 'Administrasi',
            'status' => 'waiting',
        ]);
        Complaint::create([
            'user_id' => $warga->id,
            'title' => 'Jalan rusak',
            'description' => 'Jalan desa berlubang',
            'category' => 'Infrastruktur',
            'status' => 'diterima',
        ]);
        CashTransaction::create([
            'admin_id' => $admin->id,
            'type' => 'income',
            'category' => 'Donasi',
            'amount' => 50000,
            'description' => 'Donasi kegiatan',
            'transacted_on' => now()->toDateString(),
        ]);
        CashTransaction::create([
            'admin_id' => $admin->id,
            'type' => 'expense',
            'category' => 'Operasional',
            'amount' => 15000,
            'description' => 'Perlengkapan',
            'transacted_on' => now()->toDateString(),
        ]);
        Dues::create([
            'user_id' => $warga->id,
            'month_year' => now()->format('Y-m'),
            'amount' => 20000,
            'status' => 'unpaid',
            'payment_date' => null,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Penduduk aktif')
            ->assertSee('Kepala keluarga')
            ->assertSee('Rp 50.000')
            ->assertSee('Rp 15.000')
            ->assertSee('Rp 35.000')
            ->assertSee('Rp 20.000')
            ->assertSee('Aspirasi perlu tindak lanjut');
    }

    public function test_admin_can_search_residents_and_view_family_details(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $family = Family::create(['kk_number' => '1234567890123456', 'address' => 'Jalan Desa']);
        $resident = Resident::create([
            'family_id' => $family->id,
            'nik' => '3210987654321098',
            'name' => 'Siti Warga',
            'family_role' => 'Kepala keluarga',
            'status' => 'aktif',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.residents.index', ['search' => 'Siti']))
            ->assertOk()
            ->assertSee('Siti Warga');
        $this->get(route('admin.residents.show', $resident))
            ->assertOk()
            ->assertSee('Kepala keluarga')
            ->assertSee('Jalan Desa');

        $this->put(route('admin.residents.update', $resident), [
            'name' => $resident->name,
            'nik' => $resident->nik,
            'kk_number' => $family->kk_number,
            'address' => $family->address,
            'status' => 'pindah',
        ])->assertRedirect(route('admin.residents.index'));

        $this->assertDatabaseHas('resident_status_histories', [
            'resident_id' => $resident->id,
            'admin_id' => $admin->id,
            'from_status' => 'aktif',
            'to_status' => 'pindah',
        ]);
    }

    public function test_admin_can_create_cash_transaction_and_filter_ledger(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post(route('admin.cash.store'), [
                'type' => 'income',
                'category' => 'Retribusi',
                'amount' => 70000,
                'description' => 'Pemasukan kebersihan',
                'transacted_on' => now()->toDateString(),
            ])
            ->assertRedirect(route('admin.cash.index'));

        $this->assertDatabaseHas('cash_transactions', [
            'type' => 'income',
            'category' => 'Retribusi',
            'amount' => 70000,
            'admin_id' => $admin->id,
        ]);
        $this->get(route('admin.cash.index', ['type' => 'income']))
            ->assertOk()
            ->assertSee('Pemasukan kebersihan')
            ->assertSee('Rp 70.000');
    }

    public function test_admin_can_generate_idempotent_dues_and_record_a_payment(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $warga = User::factory()->create(['role' => 'warga']);

        $this->actingAs($admin)
            ->post(route('admin.dues.generate'), ['year' => now()->year, 'amount' => 25000])
            ->assertRedirect(route('admin.dues.index'));
        $this->post(route('admin.dues.generate'), ['year' => now()->year, 'amount' => 25000])
            ->assertRedirect(route('admin.dues.index'));

        $this->assertDatabaseCount('dues', 12);
        $this->post(route('admin.dues.store'), [
            'user_id' => $warga->id,
            'month_year' => now()->format('Y-m'),
            'amount' => 25000,
            'payment_date' => now()->toDateString(),
        ])->assertRedirect(route('admin.dues.index'))->assertSessionHasNoErrors();
        $this->assertSame('paid', Dues::where('user_id', $warga->id)->where('month_year', now()->format('Y-m'))->value('status'));
        $this->assertDatabaseHas('dues', [
            'user_id' => $warga->id,
            'month_year' => now()->format('Y-m'),
            'status' => 'paid',
        ]);
        $this->assertSame(
            now()->toDateString(),
            Dues::where('user_id', $warga->id)->where('month_year', now()->format('Y-m'))->firstOrFail()->payment_date->toDateString(),
        );
        $this->assertDatabaseHas('cash_transactions', [
            'dues_id' => Dues::where('user_id', $warga->id)->where('month_year', now()->format('Y-m'))->value('id'),
            'type' => 'income',
            'category' => 'Iuran warga',
            'amount' => 25000,
        ]);
        $this->assertDatabaseCount('dues', 12);
    }

    public function test_letter_cannot_be_printed_until_admin_assigns_official_number_and_approves_it(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $warga = User::factory()->create(['role' => 'warga']);
        $letter = LetterRequest::create([
            'user_id' => $warga->id,
            'letter_type' => 'Domisili',
            'purpose' => 'Administrasi',
            'status' => 'waiting',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.letters.update', $letter->id), [
                'status' => 'ready_print',
            ])
            ->assertSessionHasErrors('official_number');

        $this->patch(route('admin.letters.update', $letter->id), [
            'status' => 'ready_print',
            'official_number' => '001/DS/2026',
        ])->assertRedirect();

        $this->actingAs($warga)
            ->get(route('warga.letters.print', $letter))
            ->assertOk()
            ->assertSee('001/DS/2026');
    }

    public function test_admin_complaint_response_is_visible_to_resident_and_recorded_in_history(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $warga = User::factory()->create(['role' => 'warga']);
        $complaint = Complaint::create([
            'user_id' => $warga->id,
            'title' => 'Lampu jalan',
            'description' => 'Lampu padam',
            'category' => 'Infrastruktur',
            'status' => 'diterima',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.complaints.update', $complaint->id), [
                'status' => 'diproses',
                'admin_reply' => 'Petugas akan meninjau lokasi.',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('complaint_follow_ups', [
            'complaint_id' => $complaint->id,
            'admin_id' => $admin->id,
            'status' => 'diproses',
            'reply' => 'Petugas akan meninjau lokasi.',
        ]);
        $this->actingAs($warga)
            ->get(route('warga.dashboard'))
            ->assertOk()
            ->assertSee('Petugas akan meninjau lokasi.');
    }

    public function test_monthly_report_has_print_and_spreadsheet_exports(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        CashTransaction::create([
            'admin_id' => $admin->id,
            'type' => 'income',
            'category' => 'Kegiatan',
            'amount' => 25000,
            'description' => 'Iuran kegiatan desa',
            'transacted_on' => now()->startOfMonth()->toDateString(),
        ]);

        $this->actingAs($admin)
            ->get(route('admin.monthly-reports.index', ['month' => now()->month, 'year' => now()->year]))
            ->assertOk()
            ->assertSee('Rekap')
            ->assertSee('Rp 25.000');

        $this->get(route('admin.monthly-reports.export', ['month' => now()->month, 'year' => now()->year]))
            ->assertDownload('laporan-keuangan-'.now()->format('Y-m').'.csv');
    }

    public function test_admin_can_attach_a_document_to_a_news_draft(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post(route('admin.posts.store'), [
                'title' => 'Jadwal Pelayanan',
                'category' => 'pengumuman',
                'body' => 'Jadwal layanan bulan ini.',
                'published_at' => now()->toDateString(),
                'attachment' => UploadedFile::fake()->create('jadwal.pdf', 100, 'application/pdf'),
            ])
            ->assertRedirect(route('admin.posts.index'));

        $post = PortalPost::firstOrFail();
        $this->assertNotNull($post->attachment_path);
        Storage::disk('public')->assertExists($post->attachment_path);
        $this->assertFalse($post->is_published);
    }
}
