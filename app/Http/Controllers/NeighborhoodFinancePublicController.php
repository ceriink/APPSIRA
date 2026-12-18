<?php

namespace App\Http\Controllers;

use App\Models\NeighborhoodCashTransaction;
use App\Models\VillageProfile;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class NeighborhoodFinancePublicController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'month' => ['nullable', 'integer', 'between:1,12'],
            'year' => ['nullable', 'integer', 'between:2000,2100'],
        ]);
        $month = (int) ($filters['month'] ?? now()->month);
        $year = (int) ($filters['year'] ?? now()->year);
        $start = Carbon::create($year, $month, 1)->startOfMonth();
        $end = $start->copy()->endOfMonth();
        $query = NeighborhoodCashTransaction::where('is_public', true)
            ->whereBetween('transacted_on', [$start, $end]);
        $income = (int) (clone $query)->where('type', 'income')->sum('amount');
        $expense = (int) (clone $query)->where('type', 'expense')->sum('amount');
        $balance = (int) NeighborhoodCashTransaction::where('is_public', true)
            ->where('transacted_on', '<=', $end)
            ->selectRaw("COALESCE(SUM(CASE WHEN type = 'income' THEN amount ELSE -amount END), 0) as balance")
            ->value('balance');
        $transactions = (clone $query)->latest('transacted_on')->latest('id')
            ->paginate(25, ['id', 'type', 'category', 'amount', 'public_note', 'transacted_on'])
            ->withQueryString();

        $chartStart = now()->startOfMonth()->subMonths(5);
        $chartTransactions = NeighborhoodCashTransaction::where('is_public', true)
            ->whereDate('transacted_on', '>=', $chartStart)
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
        $report = [
            'month' => $month,
            'year' => $year,
            'period' => $start->translatedFormat('F Y'),
            'income' => $income,
            'expense' => $expense,
            'balance' => $balance,
        ];
        $profile = VillageProfile::query()->first() ?? new VillageProfile(['village_name' => 'Nama Desa']);

        return view('neighborhood-finance.public', compact('transactions', 'report', 'cashByMonth', 'profile'));
    }

    public function export(Request $request): StreamedResponse
    {
        $validated = $request->validate([
            'month' => ['required', 'integer', 'between:1,12'],
            'year' => ['required', 'integer', 'between:2000,2100'],
        ]);
        $start = Carbon::create((int) $validated['year'], (int) $validated['month'], 1)->startOfMonth();
        $end = $start->copy()->endOfMonth();
        $transactions = NeighborhoodCashTransaction::where('is_public', true)
            ->whereBetween('transacted_on', [$start, $end])
            ->orderBy('transacted_on')
            ->orderBy('id')
            ->get(['type', 'category', 'amount', 'public_note', 'transacted_on']);
        $income = (int) (clone $transactions)->where('type', 'income')->sum('amount');
        $expense = (int) (clone $transactions)->where('type', 'expense')->sum('amount');
        $balance = (int) NeighborhoodCashTransaction::where('is_public', true)
            ->where('transacted_on', '<=', $end)
            ->selectRaw("COALESCE(SUM(CASE WHEN type = 'income' THEN amount ELSE -amount END), 0) as balance")
            ->value('balance');

        return response()->streamDownload(function () use ($transactions, $start, $income, $expense, $balance): void {
            $output = fopen('php://output', 'w');
            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, ['Laporan Keuangan Lingkungan (Transaksi Publik)']);
            fputcsv($output, ['Periode', $start->translatedFormat('F Y')]);
            fputcsv($output, ['Pemasukan', $income]);
            fputcsv($output, ['Pengeluaran', $expense]);
            fputcsv($output, ['Saldo transaksi yang dibagikan hingga akhir periode', $balance]);
            fputcsv($output, []);
            fputcsv($output, ['Tanggal', 'Jenis', 'Kategori', 'Nominal', 'Keterangan publik']);
            foreach ($transactions as $transaction) {
                fputcsv($output, [
                    $transaction->transacted_on->format('Y-m-d'),
                    $transaction->type === 'income' ? 'Pemasukan' : 'Pengeluaran',
                    $transaction->category,
                    $transaction->amount,
                    $transaction->public_note,
                ]);
            }
            fclose($output);
        }, 'laporan-keuangan-lingkungan-'.$start->format('Y-m').'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
