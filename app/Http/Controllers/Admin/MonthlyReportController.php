<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CashTransaction;
use App\Models\Dues;
use App\Models\LetterRequest;
use App\Models\Resident;
use App\Models\ResidentStatusHistory;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MonthlyReportController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'month' => ['nullable', 'integer', 'between:1,12'],
            'year' => ['nullable', 'integer', 'between:2000,2100'],
        ]);
        $month = (int) ($validated['month'] ?? now()->month);
        $year = (int) ($validated['year'] ?? now()->year);
        $start = Carbon::create($year, $month, 1)->startOfMonth();
        $end = $start->copy()->endOfMonth();
        $period = $start->format('Y-m');

        $income = CashTransaction::where('type', 'income')->whereBetween('transacted_on', [$start, $end])->sum('amount');
        $expense = CashTransaction::where('type', 'expense')->whereBetween('transacted_on', [$start, $end])->sum('amount');
        $balance = CashTransaction::where('transacted_on', '<=', $end)
            ->selectRaw("COALESCE(SUM(CASE WHEN type = 'income' THEN amount ELSE -amount END), 0) as balance")
            ->value('balance');
        $duesPaid = Dues::where('status', 'paid')->whereBetween('payment_date', [$start, $end])->sum('amount');
        $duesArrears = Dues::where('status', 'unpaid')->where('month_year', '<=', $period)->sum('amount');
        $report = [
            'month' => $month,
            'year' => $year,
            'period' => $start->translatedFormat('F Y'),
            'resident_additions' => Resident::whereBetween('created_at', [$start, $end])->count(),
            'resident_moves' => ResidentStatusHistory::where('to_status', 'pindah')->whereBetween('changed_at', [$start, $end])->count(),
            'resident_deaths' => ResidentStatusHistory::where('to_status', 'meninggal')->whereBetween('changed_at', [$start, $end])->count(),
            'resident_reactivated' => ResidentStatusHistory::where('to_status', 'aktif')->whereIn('from_status', ['pindah', 'meninggal'])->whereBetween('changed_at', [$start, $end])->count(),
            'letters_submitted' => LetterRequest::whereBetween('created_at', [$start, $end])->count(),
            'letters_issued' => LetterRequest::where('status', 'ready_print')->whereBetween('verified_at', [$start, $end])->count(),
            'income' => (int) $income,
            'expense' => (int) $expense,
            'balance' => (int) $balance,
            'dues_paid' => (int) $duesPaid,
            'dues_arrears' => (int) $duesArrears,
        ];
        $transactions = CashTransaction::whereBetween('transacted_on', [$start, $end])
            ->orderBy('transacted_on')
            ->get();

        return view('admin.reports.monthly', compact('report', 'transactions'));
    }

    public function export(Request $request): StreamedResponse
    {
        $validated = $request->validate([
            'month' => ['required', 'integer', 'between:1,12'],
            'year' => ['required', 'integer', 'between:2000,2100'],
        ]);
        $start = Carbon::create((int) $validated['year'], (int) $validated['month'], 1)->startOfMonth();
        $end = $start->copy()->endOfMonth();
        $transactions = CashTransaction::whereBetween('transacted_on', [$start, $end])->orderBy('transacted_on')->get();
        $period = $start->format('Y-m');
        $income = CashTransaction::where('type', 'income')->whereBetween('transacted_on', [$start, $end])->sum('amount');
        $expense = CashTransaction::where('type', 'expense')->whereBetween('transacted_on', [$start, $end])->sum('amount');
        $balance = CashTransaction::where('transacted_on', '<=', $end)
            ->selectRaw("COALESCE(SUM(CASE WHEN type = 'income' THEN amount ELSE -amount END), 0) as balance")
            ->value('balance');
        $duesPaid = Dues::where('status', 'paid')->whereBetween('payment_date', [$start, $end])->sum('amount');
        $duesArrears = Dues::where('status', 'unpaid')->where('month_year', '<=', $period)->sum('amount');
        $summary = [
            ['Periode', $start->translatedFormat('F Y')],
            ['Penduduk baru', Resident::whereBetween('created_at', [$start, $end])->count()],
            ['Penduduk pindah', ResidentStatusHistory::where('to_status', 'pindah')->whereBetween('changed_at', [$start, $end])->count()],
            ['Penduduk meninggal', ResidentStatusHistory::where('to_status', 'meninggal')->whereBetween('changed_at', [$start, $end])->count()],
            ['Penduduk aktif kembali', ResidentStatusHistory::where('to_status', 'aktif')->whereIn('from_status', ['pindah', 'meninggal'])->whereBetween('changed_at', [$start, $end])->count()],
            ['Pengajuan surat masuk', LetterRequest::whereBetween('created_at', [$start, $end])->count()],
            ['Surat terbit', LetterRequest::where('status', 'ready_print')->whereBetween('verified_at', [$start, $end])->count()],
            ['Pemasukan kas', $income],
            ['Pengeluaran kas', $expense],
            ['Saldo kas akhir', $balance],
            ['Iuran dibayar bulan ini', $duesPaid],
            ['Tunggakan tagihan', $duesArrears],
        ];

        return response()->streamDownload(function () use ($transactions, $summary): void {
            $output = fopen('php://output', 'w');
            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, ['Ringkasan laporan bulanan']);
            foreach ($summary as $row) {
                fputcsv($output, $row);
            }
            fputcsv($output, []);
            fputcsv($output, ['Tanggal', 'Jenis', 'Kategori', 'Nominal', 'Keterangan']);
            foreach ($transactions as $transaction) {
                fputcsv($output, [
                    $transaction->transacted_on->format('Y-m-d'),
                    $transaction->type === 'income' ? 'Pemasukan' : 'Pengeluaran',
                    $transaction->category,
                    $transaction->amount,
                    $transaction->description,
                ]);
            }
            fclose($output);
        }, "laporan-keuangan-{$start->format('Y-m')}.csv", [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
