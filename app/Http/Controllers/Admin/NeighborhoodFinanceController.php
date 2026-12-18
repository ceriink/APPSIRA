<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NeighborhoodCashTransaction;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class NeighborhoodFinanceController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'type' => ['nullable', Rule::in(['income', 'expense'])],
            'category' => ['nullable', 'string', 'max:120'],
            'month' => ['nullable', 'integer', 'between:1,12'],
            'year' => ['nullable', 'integer', 'between:2000,2100'],
        ]);
        $query = NeighborhoodCashTransaction::with(['admin', 'updater'])->latest('transacted_on')->latest('id');
        $query->when($filters['type'] ?? null, fn ($builder, $type) => $builder->where('type', $type));
        $query->when($filters['category'] ?? null, fn ($builder, $category) => $builder->where('category', $category));
        if (isset($filters['month'], $filters['year'])) {
            $start = Carbon::create((int) $filters['year'], (int) $filters['month'], 1)->startOfMonth();
            $query->whereBetween('transacted_on', [$start, $start->copy()->endOfMonth()]);
        } elseif (isset($filters['year'])) {
            $query->whereYear('transacted_on', $filters['year']);
        } elseif (isset($filters['month'])) {
            $query->whereMonth('transacted_on', $filters['month']);
        }

        $summaryQuery = clone $query;
        $income = (int) (clone $summaryQuery)->where('type', 'income')->sum('amount');
        $expense = (int) (clone $summaryQuery)->where('type', 'expense')->sum('amount');
        $transactions = $query->paginate(20)->withQueryString();
        $categories = NeighborhoodCashTransaction::query()->distinct()->orderBy('category')->pluck('category');
        $cashIncome = (int) NeighborhoodCashTransaction::where('type', 'income')->sum('amount');
        $cashExpense = (int) NeighborhoodCashTransaction::where('type', 'expense')->sum('amount');
        $balance = $cashIncome - $cashExpense;

        $chartStart = now()->startOfMonth()->subMonths(5);
        $chartTransactions = NeighborhoodCashTransaction::whereDate('transacted_on', '>=', $chartStart)
            ->get(['type', 'amount', 'transacted_on'])
            ->groupBy(fn (NeighborhoodCashTransaction $transaction) => $transaction->transacted_on->format('Y-m'));
        $cashByMonth = collect(range(0, 5))->map(function (int $offset) use ($chartStart, $chartTransactions) {
            $month = $chartStart->copy()->addMonths($offset);
            $entries = $chartTransactions->get($month->format('Y-m'), collect());

            return [
                'label' => $month->translatedFormat('M y'),
                'income' => (int) $entries->where('type', 'income')->sum('amount'),
                'expense' => (int) $entries->where('type', 'expense')->sum('amount'),
            ];
        });

        return view('admin.neighborhood-finance.index', compact(
            'transactions',
            'categories',
            'income',
            'expense',
            'balance',
            'cashByMonth',
        ));
    }

    public function create(): View
    {
        return view('admin.neighborhood-finance.form', ['transaction' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedTransaction($request);
        $path = $request->file('attachment')?->store('neighborhood-cash', 'local');
        if ($request->hasFile('attachment') && ! $path) {
            throw ValidationException::withMessages(['attachment' => 'Bukti transaksi gagal disimpan. Silakan coba kembali.']);
        }

        try {
            NeighborhoodCashTransaction::create($this->transactionData($validated, $request, $path));
        } catch (\Throwable $exception) {
            if ($path) {
                Storage::disk('local')->delete($path);
            }
            throw $exception;
        }

        return redirect()->route('admin.neighborhood-finance.index')->with('success', 'Transaksi kas lingkungan berhasil dicatat.');
    }

    public function edit(NeighborhoodCashTransaction $transaction): View
    {
        return view('admin.neighborhood-finance.form', compact('transaction'));
    }

    public function update(Request $request, NeighborhoodCashTransaction $transaction): RedirectResponse
    {
        $validated = $this->validatedTransaction($request);
        $newPath = $request->file('attachment')?->store('neighborhood-cash', 'local');
        if ($request->hasFile('attachment') && ! $newPath) {
            throw ValidationException::withMessages(['attachment' => 'Bukti transaksi gagal disimpan. Silakan coba kembali.']);
        }

        $oldPath = $transaction->attachment;
        try {
            $transaction->update($this->transactionData($validated, $request, $newPath ?? $oldPath, false));
        } catch (\Throwable $exception) {
            if ($newPath) {
                Storage::disk('local')->delete($newPath);
            }
            throw $exception;
        }
        if ($newPath && $oldPath) {
            Storage::disk('local')->delete($oldPath);
        }

        return redirect()->route('admin.neighborhood-finance.index')->with('success', 'Transaksi kas lingkungan berhasil diperbarui.');
    }

    public function updateVisibility(Request $request, NeighborhoodCashTransaction $transaction): RedirectResponse
    {
        $validated = $request->validate([
            'is_public' => ['nullable', 'boolean'],
            'public_note' => ['nullable', 'required_if:is_public,1', 'string', 'max:1000'],
        ]);
        $isPublic = $request->boolean('is_public');
        $transaction->update([
            'is_public' => $isPublic,
            'public_note' => $isPublic ? $validated['public_note'] : null,
        ]);

        return back()->with('success', 'Pengaturan berbagi transaksi berhasil diperbarui.');
    }

    public function downloadAttachment(NeighborhoodCashTransaction $transaction)
    {
        abort_unless($transaction->attachment && Storage::disk('local')->exists($transaction->attachment), 404);

        return Storage::disk('local')->download($transaction->attachment, basename($transaction->attachment));
    }

    public function report(Request $request): View
    {
        $period = $this->validatedPeriod($request);
        $report = $this->reportData($period['month'], $period['year']);

        return view('admin.neighborhood-finance.report', compact('report'));
    }

    public function export(Request $request): StreamedResponse
    {
        $period = $this->validatedPeriod($request, true);
        $report = $this->reportData($period['month'], $period['year']);

        return response()->streamDownload(function () use ($report): void {
            $output = fopen('php://output', 'w');
            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, ['Laporan Keuangan Lingkungan']);
            fputcsv($output, ['Periode', $report['period']]);
            fputcsv($output, ['Pemasukan', $report['income']]);
            fputcsv($output, ['Pengeluaran', $report['expense']]);
            fputcsv($output, ['Saldo akhir', $report['balance']]);
            fputcsv($output, []);
            fputcsv($output, ['Tanggal', 'Jenis', 'Kategori', 'Nominal', 'Keterangan']);
            foreach ($report['transactions'] as $transaction) {
                fputcsv($output, [
                    $transaction->transacted_on->format('Y-m-d'),
                    $transaction->type === 'income' ? 'Pemasukan' : 'Pengeluaran',
                    $transaction->category,
                    $transaction->amount,
                    $transaction->description,
                ]);
            }
            fclose($output);
        }, 'laporan-keuangan-lingkungan-'.$report['year'].'-'.str_pad((string) $report['month'], 2, '0', STR_PAD_LEFT).'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function validatedTransaction(Request $request): array
    {
        return $request->validate([
            'type' => ['required', Rule::in(['income', 'expense'])],
            'category' => ['required', 'string', 'max:120'],
            'amount' => ['required', 'integer', 'min:1', 'max:1000000000000'],
            'description' => ['required', 'string', 'max:5000'],
            'transacted_on' => ['required', 'date'],
            'is_public' => ['nullable', 'boolean'],
            'public_note' => ['nullable', 'required_if:is_public,1', 'string', 'max:1000'],
            'attachment' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf,doc,docx,xls,xlsx', 'max:10240'],
        ]);
    }

    private function transactionData(array $validated, Request $request, ?string $attachment, bool $isNew = true): array
    {
        $isPublic = $request->boolean('is_public');
        $data = [
            'type' => $validated['type'],
            'category' => $validated['category'],
            'amount' => $validated['amount'],
            'description' => $validated['description'],
            'transacted_on' => $validated['transacted_on'],
            'is_public' => $isPublic,
            'public_note' => $isPublic ? $validated['public_note'] : null,
            'attachment' => $attachment,
        ];

        return $isNew
            ? $data + ['admin_id' => $request->user()->id]
            : $data + ['updated_by' => $request->user()->id];
    }

    private function validatedPeriod(Request $request, bool $required = false): array
    {
        $validated = $request->validate([
            'month' => [$required ? 'required' : 'nullable', 'integer', 'between:1,12'],
            'year' => [$required ? 'required' : 'nullable', 'integer', 'between:2000,2100'],
        ]);

        return [
            'month' => (int) ($validated['month'] ?? now()->month),
            'year' => (int) ($validated['year'] ?? now()->year),
        ];
    }

    private function reportData(int $month, int $year): array
    {
        $start = Carbon::create($year, $month, 1)->startOfMonth();
        $end = $start->copy()->endOfMonth();
        $transactions = NeighborhoodCashTransaction::whereBetween('transacted_on', [$start, $end])
            ->orderBy('transacted_on')
            ->orderBy('id')
            ->get();
        $income = (int) $transactions->where('type', 'income')->sum('amount');
        $expense = (int) $transactions->where('type', 'expense')->sum('amount');
        $balance = (int) NeighborhoodCashTransaction::where('transacted_on', '<=', $end)
            ->selectRaw("COALESCE(SUM(CASE WHEN type = 'income' THEN amount ELSE -amount END), 0) as balance")
            ->value('balance');

        return [
            'month' => $month,
            'year' => $year,
            'period' => $start->translatedFormat('F Y'),
            'income' => $income,
            'expense' => $expense,
            'balance' => $balance,
            'transactions' => $transactions,
        ];
    }
}
