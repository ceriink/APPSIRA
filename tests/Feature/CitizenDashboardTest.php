<?php

namespace Tests\Feature;

use App\Models\CashTransaction;
use App\Models\Complaint;
use App\Models\ComplaintFollowUp;
use App\Models\Dues;
use App\Models\Family;
use App\Models\LetterRequest;
use App\Models\PortalPost;
use App\Models\Resident;
use App\Models\User;
use App\Notifications\PortalPostPublished;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CitizenDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_warga_dashboard_shows_only_their_own_profile_services_and_public_finance(): void
    {
        $warga = User::factory()->create(['role' => 'warga', 'name' => 'Warga Satu']);
        $family = Family::create(['kk_number' => '1234567890123456', 'address' => 'Alamat Keluarga']);
        $resident = Resident::create([
            'family_id' => $family->id,
            'nik' => '3210987654321098',
            'name' => $warga->name,
            'family_role' => 'Kepala keluarga',
            'status' => 'aktif',
            'birth_place' => 'Bandung',
            'occupation' => 'Petani',
        ]);
        Resident::create([
            'family_id' => $family->id,
            'nik' => '3210987654321099',
            'name' => 'Anggota Keluarga',
            'family_role' => 'Anak',
            'status' => 'aktif',
        ]);
        $warga->update(['resident_id' => $resident->id]);
        $post = PortalPost::create([
            'title' => 'Jadwal Pelayanan',
            'slug' => 'jadwal-pelayanan',
            'category' => 'pengumuman',
            'body' => 'Informasi layanan desa.',
            'is_published' => true,
            'published_at' => now(),
        ]);
        $warga->notify(new PortalPostPublished($post));
        LetterRequest::create([
            'user_id' => $warga->id,
            'letter_type' => 'Domisili',
            'purpose' => 'Keperluan sekolah',
            'status' => 'waiting',
        ]);
        $complaint = Complaint::create([
            'user_id' => $warga->id,
            'title' => 'Lampu jalan',
            'description' => 'Lampu padam',
            'category' => 'Infrastruktur',
            'status' => 'diproses',
            'admin_reply' => 'Petugas akan datang.',
        ]);
        ComplaintFollowUp::create([
            'complaint_id' => $complaint->id,
            'admin_id' => null,
            'status' => 'diproses',
            'reply' => 'Pemeriksaan dijadwalkan.',
        ]);
        Dues::create([
            'user_id' => $warga->id,
            'month_year' => now()->format('Y-m'),
            'amount' => 20000,
            'status' => 'paid',
            'payment_date' => now()->toDateString(),
        ]);
        CashTransaction::create([
            'type' => 'income',
            'category' => 'Bantuan kegiatan',
            'amount' => 50000,
            'description' => 'Keterangan internal tidak untuk publik',
            'public_note' => 'Dukungan kegiatan warga',
            'is_public' => true,
            'transacted_on' => now()->toDateString(),
        ]);
        CashTransaction::create([
            'type' => 'expense',
            'category' => 'Data rahasia',
            'amount' => 900000,
            'description' => 'Transaksi internal rahasia',
            'is_public' => false,
            'transacted_on' => now()->toDateString(),
        ]);

        $this->actingAs($warga)
            ->get(route('warga.dashboard'))
            ->assertOk()
            ->assertSee('Warga Satu')
            ->assertSee('Alamat Keluarga')
            ->assertSee('Kepala keluarga')
            ->assertSee('Anggota Keluarga')
            ->assertDontSee('3210987654321099')
            ->assertSee('Domisili')
            ->assertSee('Jadwal Pelayanan')
            ->assertSee('Pemeriksaan dijadwalkan.')
            ->assertSee('Dukungan kegiatan warga')
            ->assertSee('Rp 50.000')
            ->assertDontSee('Keterangan internal tidak untuk publik')
            ->assertDontSee('Data rahasia')
            ->assertDontSee('Transaksi internal rahasia');
    }

    public function test_finance_page_only_lists_explicitly_public_transactions(): void
    {
        $warga = User::factory()->create(['role' => 'warga']);
        CashTransaction::create([
            'type' => 'expense',
            'category' => 'Penerangan jalan',
            'amount' => 12000,
            'description' => 'Catatan internal admin',
            'public_note' => 'Pembelian lampu jalan.',
            'is_public' => true,
            'transacted_on' => now()->toDateString(),
        ]);
        CashTransaction::create([
            'type' => 'expense',
            'category' => 'Rahasia',
            'amount' => 99000,
            'description' => 'Keterangan internal',
            'is_public' => false,
            'transacted_on' => now()->toDateString(),
        ]);

        $this->actingAs($warga)
            ->get(route('warga.finance', ['month' => now()->month, 'year' => now()->year]))
            ->assertOk()
            ->assertSee('Penerangan jalan')
            ->assertSee('Pembelian lampu jalan.')
            ->assertSee('Rp 12.000')
            ->assertDontSee('Catatan internal admin')
            ->assertDontSee('Rahasia')
            ->assertDontSee('Keterangan internal');
    }

    public function test_admin_must_opt_in_with_a_safe_summary_before_cash_transaction_is_public(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $warga = User::factory()->create(['role' => 'warga']);

        $this->actingAs($admin)
            ->post(route('admin.cash.store'), [
                'type' => 'expense',
                'category' => 'Pemeliharaan',
                'amount' => 30000,
                'description' => 'Catatan internal yang sensitif',
                'transacted_on' => now()->toDateString(),
            ])
            ->assertRedirect(route('admin.cash.index'));
        $transaction = CashTransaction::firstOrFail();
        $this->assertFalse($transaction->is_public);

        $this->patch(route('admin.cash.visibility', $transaction), [
            'is_public' => '1',
        ])->assertSessionHasErrors('public_note');

        $this->patch(route('admin.cash.visibility', $transaction), [
            'is_public' => '1',
            'public_note' => 'Perawatan fasilitas umum.',
        ])->assertRedirect();

        $this->actingAs($warga)
            ->get(route('warga.finance', ['month' => now()->month, 'year' => now()->year]))
            ->assertSee('Perawatan fasilitas umum.')
            ->assertDontSee('Catatan internal yang sensitif');
    }

    public function test_letter_documents_are_private_and_only_downloadable_by_admin(): void
    {
        Storage::fake('local');
        $warga = User::factory()->create(['role' => 'warga']);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($warga)
            ->post(route('warga.letter.store'), [
                'letter_type' => 'Domisili',
                'description' => 'Keperluan administrasi',
                'supporting_document' => UploadedFile::fake()->create('persyaratan.pdf', 100, 'application/pdf'),
            ])
            ->assertRedirect(route('warga.dashboard'));

        $letter = LetterRequest::firstOrFail();
        Storage::disk('local')->assertExists($letter->supporting_document_path);
        $this->actingAs($warga)
            ->get(route('admin.letters.document', $letter))
            ->assertForbidden();
        $this->actingAs($admin)
            ->get(route('admin.letters.document', $letter))
            ->assertOk();
    }
}
