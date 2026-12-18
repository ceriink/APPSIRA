<?php

namespace App\Http\Controllers;

use App\Models\CashTransaction;
use App\Models\Complaint;
use App\Models\Dues;
use App\Models\LetterRequest;
use App\Models\PortalPost;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CitizenDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user()->load([
            'resident.family.residents:id,family_id,name,family_role,status',
        ]);
        $currentYear = now()->year;
        $letters = LetterRequest::where('user_id', $user->id)
            ->latest()
            ->limit(5)
            ->get(['id', 'user_id', 'letter_type', 'purpose', 'status', 'official_number', 'rejection_note', 'created_at']);
        $complaints = Complaint::where('user_id', $user->id)
            ->with(['followUps' => fn ($query) => $query
                ->select('id', 'complaint_id', 'status', 'reply', 'created_at')
                ->latest()])
            ->latest()
            ->limit(4)
            ->get(['id', 'user_id', 'title', 'category', 'status', 'admin_reply', 'created_at']);
        $dues = Dues::where('user_id', $user->id)
            ->whereBetween('month_year', ["{$currentYear}-01", "{$currentYear}-12"])
            ->orderByDesc('month_year')
            ->get(['id', 'month_year', 'amount', 'status', 'payment_date']);
        $announcements = PortalPost::where('is_published', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->latest('published_at')
            ->limit(4)
            ->get(['id', 'title', 'slug', 'category', 'excerpt', 'body', 'published_at']);
        $notifications = $user->notifications()
            ->latest()
            ->limit(5)
            ->get(['id', 'data', 'read_at', 'created_at']);

        $publicIncome = (int) CashTransaction::where('is_public', true)->where('type', 'income')->sum('amount');
        $publicExpense = (int) CashTransaction::where('is_public', true)->where('type', 'expense')->sum('amount');
        $publicBalance = $publicIncome - $publicExpense;
        $chartStart = Carbon::now()->startOfMonth()->subMonths(5);
        $chartTransactions = CashTransaction::where('is_public', true)
            ->whereDate('transacted_on', '>=', $chartStart)
            ->get(['type', 'amount', 'transacted_on'])
            ->groupBy(fn (CashTransaction $transaction) => $transaction->transacted_on->format('Y-m'));
        $publicCashByMonth = collect(range(0, 5))->map(function (int $offset) use ($chartStart, $chartTransactions) {
            $month = $chartStart->copy()->addMonths($offset);
            $transactions = $chartTransactions->get($month->format('Y-m'), collect());

            return [
                'label' => $month->translatedFormat('M y'),
                'income' => $transactions->where('type', 'income')->sum('amount'),
                'expense' => $transactions->where('type', 'expense')->sum('amount'),
            ];
        });
        $publicTransactions = CashTransaction::where('is_public', true)
            ->latest('transacted_on')
            ->limit(6)
            ->get(['id', 'type', 'category', 'amount', 'public_note', 'transacted_on']);

        $finance = [
            'income' => $publicIncome,
            'expense' => $publicExpense,
            'balance' => $publicBalance,
            'duesPaid' => (int) $dues->where('status', 'paid')->sum('amount'),
            'duesOutstanding' => (int) $dues->where('status', 'unpaid')->sum('amount'),
        ];

        return view('warga.dashboard', compact(
            'user',
            'letters',
            'complaints',
            'dues',
            'announcements',
            'notifications',
            'finance',
            'publicCashByMonth',
            'publicTransactions',
            'currentYear',
        ));
    }

    public function finance(Request $request): View
    {
        $filters = $request->validate([
            'month' => ['nullable', 'integer', 'between:1,12'],
            'year' => ['nullable', 'integer', 'between:2000,2100'],
        ]);
        $month = (int) ($filters['month'] ?? now()->month);
        $year = (int) ($filters['year'] ?? now()->year);
        $start = Carbon::create($year, $month, 1)->startOfMonth();
        $end = $start->copy()->endOfMonth();
        $query = CashTransaction::where('is_public', true)
            ->whereBetween('transacted_on', [$start, $end]);
        $income = (int) (clone $query)->where('type', 'income')->sum('amount');
        $expense = (int) (clone $query)->where('type', 'expense')->sum('amount');
        $balance = (int) CashTransaction::where('is_public', true)
            ->where('transacted_on', '<=', $end)
            ->selectRaw("COALESCE(SUM(CASE WHEN type = 'income' THEN amount ELSE -amount END), 0) as balance")
            ->value('balance');
        $transactions = $query
            ->latest('transacted_on')
            ->paginate(20, ['id', 'type', 'category', 'amount', 'public_note', 'transacted_on'])
            ->withQueryString();
        $report = [
            'month' => $month,
            'year' => $year,
            'period' => $start->translatedFormat('F Y'),
            'income' => $income,
            'expense' => $expense,
            'balance' => $balance,
        ];

        return view('warga.finance', compact('transactions', 'report'));
    }
}
