<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CashTransaction;
use App\Models\Complaint;
use App\Models\Dues;
use App\Models\Family;
use App\Models\LetterRequest;
use App\Models\Resident;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $cashIncome = CashTransaction::where('type', 'income')->sum('amount');
        $cashExpense = CashTransaction::where('type', 'expense')->sum('amount');
        $duesPaid = Dues::where('status', 'paid')->sum('amount');
        $duesOutstanding = Dues::whereIn('status', ['unpaid', 'pending'])->sum('amount');

        $stats = [
            'residents' => Resident::count(),
            'families' => Family::count(),
            'activeResidents' => Resident::where('status', 'aktif')->count(),
            'letters' => LetterRequest::count(),
            'lettersPending' => LetterRequest::whereIn('status', ['waiting', 'verified'])->count(),
            'complaints' => Complaint::whereIn('status', ['diterima', 'diproses'])->count(),
            'income' => $cashIncome,
            'expense' => $cashExpense,
            'balance' => $cashIncome - $cashExpense,
            'duesPaid' => $duesPaid,
            'duesOutstanding' => $duesOutstanding,
        ];

        $chartStart = Carbon::now()->startOfMonth()->subMonths(5);
        $transactions = CashTransaction::query()
            ->whereDate('transacted_on', '>=', $chartStart)
            ->get(['type', 'amount', 'transacted_on'])
            ->groupBy(fn (CashTransaction $transaction) => $transaction->transacted_on->format('Y-m'));
        $cashByMonth = collect(range(0, 5))->map(function (int $offset) use ($chartStart, $transactions) {
            $month = $chartStart->copy()->addMonths($offset);
            $entries = $transactions->get($month->format('Y-m'), collect());

            return [
                'label' => $month->translatedFormat('M y'),
                'income' => $entries->where('type', 'income')->sum('amount'),
                'expense' => $entries->where('type', 'expense')->sum('amount'),
            ];
        });

        $recentDues = Dues::with('user')->latest()->take(5)->get();
        $users = User::forCurrentTenant()->where('role', 'warga')->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'cashByMonth', 'recentDues', 'users'));
    }
}
