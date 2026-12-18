<?php

namespace App\Http\Controllers;

use App\Models\DuePayment;
use App\Models\Dues;
use App\Models\User;
use App\Notifications\DuesNotice;
use App\Services\NotificationDeliveryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class DuePaymentController extends Controller
{
    public function submit(Request $request, Dues $due): RedirectResponse
    {
        abort_unless((int) $due->user_id === (int) $request->user()->getKey(), 404);
        $validated = $request->validate([
            'proof' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'reference' => ['nullable', 'string', 'max:100'],
        ]);
        $path = $request->file('proof')->store('due-proofs', 'local');
        if (! $path) {
            throw ValidationException::withMessages(['proof' => 'Bukti pembayaran gagal disimpan. Silakan coba kembali.']);
        }

        try {
            DB::transaction(function () use ($due, $request, $validated, $path): void {
                $lockedDue = Dues::whereKey($due->id)->lockForUpdate()->firstOrFail();
                if ($lockedDue->status === 'paid' || $lockedDue->payments()->where('status', 'pending')->exists()) {
                    throw ValidationException::withMessages(['proof' => 'Tagihan ini sudah lunas atau sedang menunggu verifikasi.']);
                }

                $payment = $lockedDue->payments()->create([
                    'user_id' => $request->user()->id,
                    'amount' => $lockedDue->amount,
                    'proof_path' => $path,
                    'reference' => $validated['reference'] ?? null,
                    'payment_method' => 'manual',
                    'status' => 'pending',
                    'submitted_at' => now(),
                ]);
                $lockedDue->update(['status' => 'pending']);

                User::forCurrentTenant()->where('role', 'admin')->get()->each(function (User $admin) use ($payment): void {
                    $admin->notify(new DuesNotice(
                        'Bukti pembayaran iuran perlu diverifikasi',
                        $payment->user->name.' mengirim bukti pembayaran sebesar Rp '.number_format($payment->amount, 0, ',', '.').'.',
                        route('admin.dues.payments.index'),
                        'payment_review',
                    ));
                });
            });
        } catch (\Throwable $exception) {
            Storage::disk('local')->delete($path);
            throw $exception;
        }

        return back()->with('success', 'Bukti pembayaran terkirim dan menunggu verifikasi admin.');
    }

    public function adminIndex(): View
    {
        $payments = DuePayment::with(['due.dueType', 'user'])
            ->where('status', 'pending')
            ->latest('submitted_at')
            ->paginate(25);

        return view('admin.dues.payments', compact('payments'));
    }

    public function verify(Request $request, DuePayment $payment, NotificationDeliveryService $notifications): RedirectResponse
    {
        $validated = $request->validate([
            'decision' => ['required', 'in:approved,rejected'],
            'admin_note' => ['nullable', 'required_if:decision,rejected', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($request, $payment, $validated, $notifications): void {
            $lockedPayment = DuePayment::whereKey($payment->id)->lockForUpdate()->firstOrFail();
            if ($lockedPayment->status !== 'pending') {
                throw ValidationException::withMessages(['payment' => 'Pembayaran ini sudah diproses sebelumnya.']);
            }

            $due = Dues::whereKey($lockedPayment->dues_id)->lockForUpdate()->firstOrFail();
            $approved = $validated['decision'] === 'approved';
            $lockedPayment->update([
                'status' => $approved ? 'approved' : 'rejected',
                'verified_by' => $request->user()->id,
                'admin_note' => $validated['admin_note'] ?? null,
                'verified_at' => now(),
            ]);

            if ($approved) {
                if ($due->status === 'paid') {
                    throw ValidationException::withMessages(['payment' => 'Tagihan sudah lunas dan tidak dapat dibayar kembali.']);
                }

                $due->update(['status' => 'paid', 'payment_date' => today()]);
                $due->cashTransaction()->updateOrCreate([], [
                    'admin_id' => $request->user()->id,
                    'type' => 'income',
                    'category' => 'Iuran warga',
                    'amount' => $lockedPayment->amount,
                    'description' => 'Pembayaran '.($due->dueType?->name ?? 'iuran').' periode '.$due->period_key.' - '.$lockedPayment->user->name,
                    'is_public' => false,
                    'transacted_on' => today(),
                ]);
            } else {
                $due->update(['status' => 'unpaid']);
            }

            $notice = new DuesNotice(
                $approved ? 'Pembayaran iuran berhasil diverifikasi' : 'Bukti pembayaran perlu diperbaiki',
                $approved
                    ? 'Pembayaran sebesar Rp '.number_format($lockedPayment->amount, 0, ',', '.').' telah disetujui. Kuitansi tersedia di halaman tagihan.'
                    : 'Bukti pembayaran ditolak. Catatan admin: '.($validated['admin_note'] ?? 'Silakan hubungi admin.'),
                route('warga.dues.index'),
                'payment',
            );
            $notifications->sendToUser($lockedPayment->user, $notice, $notice->notificationType(), $notice->pushPayload());
        });

        return back()->with('success', $validated['decision'] === 'approved' ? 'Pembayaran disetujui dan dicatat pada kas desa.' : 'Pembayaran ditolak dan warga telah diberi tahu.');
    }

    public function downloadProof(DuePayment $payment)
    {
        abort_unless(Storage::disk('local')->exists($payment->proof_path), 404);

        return Storage::disk('local')->download($payment->proof_path, 'bukti-pembayaran-'.$payment->id.'.'.pathinfo($payment->proof_path, PATHINFO_EXTENSION));
    }

    public function receipt(Request $request, Dues $due): View
    {
        abort_unless((int) $due->user_id === (int) $request->user()->getKey() && $due->status === 'paid', 404);
        $payment = $due->payments()->where('status', 'approved')->latest('verified_at')->firstOrFail();

        return view('warga.dues.receipt', compact('due', 'payment'));
    }
}
