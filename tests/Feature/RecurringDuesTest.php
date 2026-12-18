<?php

namespace Tests\Feature;

use App\Models\DuePayment;
use App\Models\Dues;
use App\Models\DuesType;
use App\Models\User;
use App\Notifications\DuesNotice;
use App\Services\DuesBillingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RecurringDuesTest extends TestCase
{
    use RefreshDatabase;

    public function test_billing_generates_current_period_once_and_targets_only_selected_citizens(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $target = User::factory()->create(['role' => 'warga']);
        $other = User::factory()->create(['role' => 'warga']);
        $type = DuesType::create([
            'created_by' => $admin->id,
            'name' => 'Iuran kebersihan',
            'amount' => 25000,
            'period' => 'monthly',
            'due_day' => 10,
            'target_scope' => 'selected',
            'is_active' => true,
        ]);
        $type->users()->attach($target);

        $billing = app(DuesBillingService::class);
        $this->assertSame(1, $billing->issueCurrentBills());
        $this->assertSame(0, $billing->issueCurrentBills());

        $this->assertDatabaseCount('dues', 1);
        $this->assertDatabaseHas('dues', [
            'user_id' => $target->id,
            'dues_type_id' => $type->id,
            'period_key' => now()->format('Y-m'),
            'status' => 'unpaid',
        ]);
        $this->assertDatabaseMissing('dues', ['user_id' => $other->id]);
        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $target->id,
            'type' => DuesNotice::class,
        ]);
    }

    public function test_admin_can_create_a_recurring_dues_type_and_view_the_management_page(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $citizen = User::factory()->create(['role' => 'warga']);

        $this->actingAs($admin)
            ->get(route('admin.dues.types.create'))
            ->assertOk()
            ->assertSee('Buat Jenis Tagihan');
        $this->post(route('admin.dues.types.store'), [
            'name' => 'Iuran kebersihan tahunan',
            'amount' => 50000,
            'period' => 'yearly',
            'due_day' => 10,
            'due_month' => 6,
            'target_scope' => 'selected',
            'recipients' => [$citizen->id],
            'is_active' => '1',
        ])->assertRedirect(route('admin.dues.types.index'));

        $this->get(route('admin.dues.types.index'))
            ->assertOk()
            ->assertSee('Iuran kebersihan tahunan')
            ->assertSee('1 warga terpilih');
        $this->assertDatabaseHas('dues_types', [
            'name' => 'Iuran kebersihan tahunan',
            'period' => 'yearly',
            'due_day' => 10,
            'due_month' => 6,
            'target_scope' => 'selected',
        ]);
        $this->assertDatabaseHas('dues_type_user', [
            'dues_type_id' => DuesType::where('name', 'Iuran kebersihan tahunan')->value('id'),
            'user_id' => $citizen->id,
        ]);
    }

    public function test_due_reminders_and_overdue_notices_are_sent_only_once(): void
    {
        $citizen = User::factory()->create(['role' => 'warga']);
        $upcoming = Dues::create([
            'user_id' => $citizen->id,
            'month_year' => now()->format('Y-m'),
            'amount' => 10000,
            'status' => 'unpaid',
            'due_date' => today()->addDays(2)->toDateString(),
        ]);
        $overdue = Dues::create([
            'user_id' => $citizen->id,
            'month_year' => now()->format('Y-m'),
            'amount' => 15000,
            'status' => 'unpaid',
            'due_date' => today()->subDay()->toDateString(),
        ]);
        $billing = app(DuesBillingService::class);

        $this->assertSame(1, $billing->sendUpcomingReminders());
        $this->assertSame(0, $billing->sendUpcomingReminders());
        $this->assertSame(1, $billing->sendOverdueNotices());
        $this->assertSame(0, $billing->sendOverdueNotices());
        $this->assertNotNull($upcoming->fresh()->reminder_notified_at);
        $this->assertNotNull($overdue->fresh()->overdue_notified_at);
        $this->assertDatabaseCount('notifications', 2);
    }

    public function test_citizen_can_submit_private_payment_proof_and_admin_verification_records_private_cash_and_receipt(): void
    {
        Storage::fake('local');
        $admin = User::factory()->create(['role' => 'admin']);
        $citizen = User::factory()->create(['role' => 'warga']);
        $type = DuesType::create([
            'created_by' => $admin->id,
            'name' => 'Iuran keamanan',
            'amount' => 30000,
            'period' => 'monthly',
            'due_day' => 10,
            'target_scope' => 'all',
            'is_active' => true,
        ]);
        $due = Dues::create([
            'user_id' => $citizen->id,
            'dues_type_id' => $type->id,
            'month_year' => now()->format('Y-m'),
            'period_key' => now()->format('Y-m'),
            'amount' => 30000,
            'status' => 'unpaid',
            'due_date' => now()->addDays(2)->toDateString(),
        ]);

        $this->actingAs($citizen)
            ->post(route('warga.dues.payments.store', $due), [
                'proof' => UploadedFile::fake()->create('transfer.pdf', 100, 'application/pdf'),
                'reference' => 'TRX-001',
            ])
            ->assertRedirect();

        $payment = DuePayment::firstOrFail();
        $this->assertSame('pending', $payment->status);
        Storage::disk('local')->assertExists($payment->proof_path);
        $this->assertDatabaseHas('dues', ['id' => $due->id, 'status' => 'pending']);
        $this->actingAs($citizen)
            ->get(route('admin.dues.payments.proof', $payment))
            ->assertForbidden();
        $this->actingAs($admin)->get(route('admin.dues.payments.index'))
            ->assertOk()
            ->assertSee($citizen->name);
        $this->get(route('admin.notifications.index'))
            ->assertOk()
            ->assertSee('Bukti pembayaran iuran perlu diverifikasi');
        $this->get(route('admin.dues.payments.proof', $payment))->assertOk();

        $this->patch(route('admin.dues.payments.verify', $payment), ['decision' => 'approved'])
            ->assertRedirect();

        $this->assertDatabaseHas('due_payments', [
            'id' => $payment->id,
            'status' => 'approved',
            'verified_by' => $admin->id,
        ]);
        $this->assertDatabaseHas('dues', ['id' => $due->id, 'status' => 'paid']);
        $this->assertDatabaseHas('cash_transactions', [
            'dues_id' => $due->id,
            'type' => 'income',
            'amount' => 30000,
            'is_public' => false,
        ]);
        $this->assertSame('payment', $citizen->notifications()->firstOrFail()->data['notification_type']);

        $this->actingAs($citizen)
            ->get(route('warga.dues.receipt', $due))
            ->assertOk()
            ->assertSee('Kuitansi Pembayaran')
            ->assertSee('Rp 30.000');
        $this->actingAs(User::factory()->create(['role' => 'warga']))
            ->get(route('warga.dues.receipt', $due))
            ->assertNotFound();
    }

    public function test_rejected_payment_requires_admin_note_and_allows_citizen_to_resubmit(): void
    {
        Storage::fake('local');
        $admin = User::factory()->create(['role' => 'admin']);
        $citizen = User::factory()->create(['role' => 'warga']);
        $due = Dues::create([
            'user_id' => $citizen->id,
            'month_year' => now()->format('Y-m'),
            'period_key' => now()->format('Y-m'),
            'amount' => 10000,
            'status' => 'unpaid',
            'due_date' => now()->addDays(2)->toDateString(),
        ]);
        $this->actingAs($citizen)->post(route('warga.dues.payments.store', $due), [
            'proof' => UploadedFile::fake()->create('bukti.pdf', 100, 'application/pdf'),
        ])->assertRedirect();
        $payment = DuePayment::firstOrFail();

        $this->actingAs($admin)->patch(route('admin.dues.payments.verify', $payment), [
            'decision' => 'rejected',
        ])->assertSessionHasErrors('admin_note');
        $this->patch(route('admin.dues.payments.verify', $payment), [
            'decision' => 'rejected',
            'admin_note' => 'Bukti tidak terbaca.',
        ])->assertRedirect();

        $this->assertDatabaseHas('dues', ['id' => $due->id, 'status' => 'unpaid']);
        $this->actingAs($citizen)->get(route('warga.dues.index'))
            ->assertOk()
            ->assertSee('Bukti tidak terbaca.');
    }

    public function test_due_is_not_late_until_the_day_after_its_due_date(): void
    {
        $citizen = User::factory()->create(['role' => 'warga']);
        $due = Dues::create([
            'user_id' => $citizen->id,
            'month_year' => now()->format('Y-m'),
            'amount' => 10000,
            'status' => 'unpaid',
            'due_date' => today()->toDateString(),
        ]);

        $this->assertSame('unpaid', $due->display_status);
        $due->update(['due_date' => today()->subDay()->toDateString()]);
        $this->assertSame('overdue', $due->fresh()->display_status);
    }
}
