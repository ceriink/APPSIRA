<?php

namespace App\Http\Controllers;

use App\Models\DuePayment;
use App\Models\Dues;
use App\Models\User;
use App\Support\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class DuesController extends Controller
{
    public function indexAdmin()
    {
        $dues = Dues::with(['user', 'dueType', 'latestPayment'])->latest('month_year')->latest()->paginate(25);
        $totalIuran = Dues::where('status', 'paid')->sum('amount');
        $totalTagihan = Dues::whereIn('status', ['unpaid', 'pending'])->sum('amount');
        $currentYear = now()->year;
        $citizens = User::forCurrentTenant()->where('role', 'warga')
            ->with(['dues' => fn ($query) => $query->whereBetween('month_year', ["{$currentYear}-01", "{$currentYear}-12"])->with('dueType')])
            ->orderBy('name')
            ->get();
        $pendingPayments = DuePayment::where('status', 'pending')->count();

        return view('admin.dues.index', compact('dues', 'totalIuran', 'totalTagihan', 'citizens', 'currentYear', 'pendingPayments'));
    }

    public function indexWarga()
    {
        $currentYear = now()->year;
        $duesQuery = Dues::where('user_id', Auth::id());
        $totalPaid = (clone $duesQuery)->where('status', 'paid')->sum('amount');
        $totalOutstanding = (clone $duesQuery)->whereIn('status', ['unpaid', 'pending'])->sum('amount');
        $dues = $duesQuery->with(['dueType', 'payments'])->latest('due_date')->latest()->paginate(25);

        return view('warga.dues.index', compact('dues', 'totalPaid', 'totalOutstanding', 'currentYear'));
    }

    public function create()
    {
        $citizens = User::forCurrentTenant()->where('role', 'warga')->orderBy('name')->get();

        return view('admin.dues.create', compact('citizens'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => [
                'required',
                Rule::exists('users', 'id')->where(fn ($query) => $query
                    ->where('role', 'warga')
                    ->where('subscription_id', TenantContext::subscriptionId())),
            ],
            'month_year' => ['required', 'date_format:Y-m'],
            'amount' => ['required', 'integer', 'min:1', 'max:1000000000'],
            'payment_date' => ['required', 'date'],
        ]);
        DB::transaction(function () use ($validated): void {
            $due = Dues::where('user_id', $validated['user_id'])
                ->where('month_year', $validated['month_year'])
                ->lockForUpdate()
                ->first();

            if ($due?->status === 'paid') {
                throw ValidationException::withMessages([
                    'month_year' => 'Iuran untuk warga dan periode tersebut sudah lunas.',
                ]);
            }

            if ($due) {
                $due->update([
                    'amount' => $validated['amount'],
                    'status' => 'paid',
                    'payment_date' => $validated['payment_date'],
                ]);
            } else {
                $due = Dues::create($validated + ['status' => 'paid']);
            }

            $due->cashTransaction()->updateOrCreate([], [
                'admin_id' => Auth::id(),
                'type' => 'income',
                'category' => 'Iuran warga',
                'amount' => $validated['amount'],
                'description' => 'Pembayaran iuran periode '.$validated['month_year'].' - '.$due->user()->value('name'),
                'transacted_on' => $validated['payment_date'],
            ]);
        });

        return redirect()->route('admin.dues.index')->with('success', 'Pembayaran iuran berhasil dicatat.');
    }

    public function generateBills(Request $request)
    {
        $validated = $request->validate([
            'year' => ['required', 'integer', 'between:2000,2100'],
            'amount' => ['required', 'integer', 'min:1', 'max:1000000000'],
        ]);
        $users = User::forCurrentTenant()->where('role', 'warga')->pluck('id');
        $created = 0;

        DB::transaction(function () use ($validated, $users, &$created): void {
            $lastMonth = (int) $validated['year'] < now()->year
                ? 12
                : ((int) $validated['year'] === now()->year ? now()->month : 0);
            for ($month = 1; $month <= $lastMonth; $month++) {
                $period = sprintf('%d-%02d', $validated['year'], $month);
                foreach ($users as $userId) {
                    $due = Dues::firstOrCreate(
                        ['user_id' => $userId, 'month_year' => $period],
                        ['amount' => $validated['amount'], 'status' => 'unpaid', 'payment_date' => null],
                    );
                    if ($due->wasRecentlyCreated) {
                        $created++;
                    }
                }
            }
        });

        return redirect()->route('admin.dues.index')->with('success', "{$created} tagihan baru berhasil dibuat.");
    }

    public function destroy($id)
    {
        Dues::findOrFail($id)->delete();

        return redirect()->back()->with('success', 'Catatan tagihan berhasil dihapus.');
    }
}
