<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CashTransaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CashTransactionController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'type' => ['nullable', Rule::in(['income', 'expense'])],
            'category' => ['nullable', 'string', 'max:120'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);
        $query = CashTransaction::with('admin')->latest('transacted_on')->latest('id');
        $query->when($filters['type'] ?? null, fn ($builder, $type) => $builder->where('type', $type));
        $query->when($filters['category'] ?? null, fn ($builder, $category) => $builder->where('category', $category));
        $query->when($filters['from'] ?? null, fn ($builder, $from) => $builder->whereDate('transacted_on', '>=', $from));
        $query->when($filters['to'] ?? null, fn ($builder, $to) => $builder->whereDate('transacted_on', '<=', $to));

        $transactions = $query->paginate(20)->withQueryString();
        $categories = CashTransaction::query()->distinct()->orderBy('category')->pluck('category');
        $income = (clone $query)->where('type', 'income')->sum('amount');
        $expense = (clone $query)->where('type', 'expense')->sum('amount');

        return view('admin.cash.index', compact('transactions', 'categories', 'income', 'expense'));
    }

    public function create(): View
    {
        return view('admin.cash.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'type' => ['required', Rule::in(['income', 'expense'])],
            'category' => ['required', 'string', 'max:120'],
            'amount' => ['required', 'integer', 'min:1', 'max:1000000000000'],
            'description' => ['required', 'string', 'max:5000'],
            'is_public' => ['nullable', 'boolean'],
            'public_note' => ['nullable', 'required_if:is_public,1', 'string', 'max:1000'],
            'transacted_on' => ['required', 'date'],
            'attachment' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf,doc,docx,xls,xlsx', 'max:10240'],
        ]);
        $validated['admin_id'] = Auth::id();
        $validated['attachment'] = $request->file('attachment')?->store('cash-transactions', 'local');
        $validated['is_public'] = $request->boolean('is_public');
        if (! $validated['is_public']) {
            $validated['public_note'] = null;
        }
        CashTransaction::create($validated);

        return redirect()->route('admin.cash.index')->with('success', 'Transaksi kas berhasil dicatat.');
    }

    public function destroy(CashTransaction $cashTransaction): RedirectResponse
    {
        if ($cashTransaction->dues_id) {
            return back()->withErrors([
                'transaction' => 'Transaksi iuran dikelola melalui menu tagihan warga.',
            ]);
        }

        if ($cashTransaction->attachment) {
            Storage::disk('local')->delete($cashTransaction->attachment);
        }
        $cashTransaction->delete();

        return redirect()->route('admin.cash.index')->with('success', 'Transaksi kas berhasil dihapus.');
    }

    public function updateVisibility(Request $request, CashTransaction $cashTransaction): RedirectResponse
    {
        abort_if($cashTransaction->dues_id, 403, 'Pembayaran iuran warga tidak dapat dipublikasikan perorangan.');
        $validated = $request->validate([
            'is_public' => ['nullable', 'boolean'],
            'public_note' => ['nullable', 'required_if:is_public,1', 'string', 'max:1000'],
        ]);
        $isPublic = $request->boolean('is_public');
        $cashTransaction->update([
            'is_public' => $isPublic,
            'public_note' => $isPublic ? $validated['public_note'] : null,
        ]);

        return back()->with('success', 'Pengaturan publikasi transaksi berhasil diperbarui.');
    }

    public function downloadAttachment(CashTransaction $cashTransaction)
    {
        abort_unless($cashTransaction->attachment, 404);
        abort_unless(Storage::disk('local')->exists($cashTransaction->attachment), 404);

        return Storage::disk('local')->download(
            $cashTransaction->attachment,
            basename($cashTransaction->attachment),
        );
    }
}
