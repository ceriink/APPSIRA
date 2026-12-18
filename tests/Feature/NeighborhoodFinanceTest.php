<?php

namespace Tests\Feature;

use App\Models\CashTransaction;
use App\Models\NeighborhoodCashTransaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class NeighborhoodFinanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_records_separate_neighborhood_transactions_and_private_evidence(): void
    {
        Storage::fake('local');
        $admin = User::factory()->create(['role' => 'admin']);
        CashTransaction::create([
            'type' => 'income',
            'category' => 'Kas desa',
            'amount' => 100000,
            'description' => 'Dana desa',
            'transacted_on' => now()->toDateString(),
        ]);

        $this->actingAs($admin)
            ->post(route('admin.neighborhood-finance.store'), [
                'type' => 'income',
                'category' => 'Iuran kebersihan',
                'amount' => 25000,
                'description' => 'Catatan internal warga dan setoran.',
                'transacted_on' => now()->toDateString(),
                'attachment' => UploadedFile::fake()->create('bukti-iuran.pdf', 100, 'application/pdf'),
            ])
            ->assertRedirect(route('admin.neighborhood-finance.index'));

        $transaction = NeighborhoodCashTransaction::firstOrFail();
        $this->assertSame($admin->id, $transaction->admin_id);
        $this->assertFalse($transaction->is_public);
        Storage::disk('local')->assertExists($transaction->attachment);
        $this->assertDatabaseCount('cash_transactions', 1);
        $this->assertDatabaseHas('neighborhood_cash_transactions', [
            'category' => 'Iuran kebersihan',
            'amount' => 25000,
            'is_public' => false,
        ]);
        $this->actingAs($admin)->get(route('admin.neighborhood-finance.index'))
            ->assertOk()
            ->assertSee('Kas Lingkungan RT/RW / Perumahan')
            ->assertSee('Rp 25.000');
        $this->get(route('admin.neighborhood-finance.create'))->assertOk()->assertSee('iuran keamanan');
        $this->get(route('admin.neighborhood-finance.edit', $transaction))->assertOk()->assertSee('Edit Transaksi Lingkungan');
        $editor = User::factory()->create(['role' => 'admin']);
        $this->actingAs($editor)->put(route('admin.neighborhood-finance.update', $transaction), [
            'type' => 'income',
            'category' => 'Iuran kebersihan',
            'amount' => 25000,
            'description' => 'Catatan internal warga dan setoran.',
            'transacted_on' => now()->toDateString(),
        ])->assertRedirect();
        $this->assertSame($admin->id, $transaction->fresh()->admin_id);
        $this->assertSame($editor->id, $transaction->fresh()->updated_by);
        Storage::disk('local')->assertExists($transaction->fresh()->attachment);
        $this->get(route('admin.neighborhood-finance.index'))->assertSee($editor->name);
        $this->actingAs($admin)->get(route('admin.neighborhood-finance.document', $transaction))->assertOk();
        $this->actingAs(User::factory()->create(['role' => 'warga']))
            ->get(route('admin.neighborhood-finance.document', $transaction))
            ->assertForbidden();
    }

    public function test_only_published_neighborhood_records_are_visible_and_shareable_without_login(): void
    {
        $public = NeighborhoodCashTransaction::create([
            'type' => 'income',
            'category' => 'Iuran keamanan',
            'amount' => 40000,
            'description' => 'Catatan rahasia untuk admin.',
            'public_note' => 'Iuran keamanan warga bulan ini.',
            'is_public' => true,
            'transacted_on' => now()->startOfMonth()->toDateString(),
        ]);
        NeighborhoodCashTransaction::create([
            'type' => 'expense',
            'category' => 'Transaksi privat',
            'amount' => 90000,
            'description' => 'Jangan ditampilkan kepada publik.',
            'is_public' => false,
            'transacted_on' => now()->toDateString(),
        ]);

        $this->get(route('neighborhood-finance.public', ['month' => now()->month, 'year' => now()->year]))
            ->assertOk()
            ->assertSee('Keuangan RT/RW / Perumahan')
            ->assertSee('Iuran keamanan')
            ->assertSee('Iuran keamanan warga bulan ini.')
            ->assertSee('Rp 40.000')
            ->assertDontSee('Catatan rahasia untuk admin.')
            ->assertDontSee('Transaksi privat')
            ->assertDontSee('Jangan ditampilkan kepada publik.');

        $this->get(route('neighborhood-finance.public.export', ['month' => now()->month, 'year' => now()->year]))
            ->assertDownload('laporan-keuangan-lingkungan-'.now()->format('Y-m').'.csv');
        $this->assertTrue($public->is_public);
    }

    public function test_admin_can_publish_transaction_and_export_monthly_ledger_report(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $transaction = NeighborhoodCashTransaction::create([
            'admin_id' => $admin->id,
            'type' => 'expense',
            'category' => 'Sampah',
            'amount' => 12000,
            'description' => 'Pembayaran pengangkutan sampah.',
            'transacted_on' => now()->startOfMonth()->toDateString(),
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.neighborhood-finance.visibility', $transaction), [
                'is_public' => '1',
            ])
            ->assertSessionHasErrors('public_note');
        $this->patch(route('admin.neighborhood-finance.visibility', $transaction), [
            'is_public' => '1',
            'public_note' => 'Biaya pengangkutan sampah.',
        ])->assertRedirect();

        $this->get(route('admin.neighborhood-finance.report', ['month' => now()->month, 'year' => now()->year]))
            ->assertOk()
            ->assertSee('Rekap Keuangan Lingkungan')
            ->assertSee('Rp 12.000')
            ->assertSee('Pembayaran pengangkutan sampah.');
        $this->get(route('admin.neighborhood-finance.export', ['month' => now()->month, 'year' => now()->year]))
            ->assertDownload('laporan-keuangan-lingkungan-'.now()->format('Y-m').'.csv');
        $this->get(route('neighborhood-finance.public'))
            ->assertOk()
            ->assertSee('Biaya pengangkutan sampah.')
            ->assertDontSee('Pembayaran pengangkutan sampah.');
    }
}
