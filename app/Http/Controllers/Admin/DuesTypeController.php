<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DuesType;
use App\Models\User;
use App\Support\TenantContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DuesTypeController extends Controller
{
    public function index(): View
    {
        $types = DuesType::withCount('dues')->latest()->paginate(20);

        return view('admin.dues.types.index', compact('types'));
    }

    public function create(): View
    {
        $type = null;
        $citizens = User::forCurrentTenant()->where('role', 'warga')->orderBy('name')->get(['id', 'name', 'nik']);

        return view('admin.dues.types.form', compact('type', 'citizens'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedType($request);
        $recipients = $validated['recipients'] ?? [];
        unset($validated['recipients']);
        $type = DuesType::create([
            ...$validated,
            'created_by' => $request->user()->id,
            'is_active' => $request->boolean('is_active', true),
        ]);
        $type->users()->syncWithPivotValues(
            $type->target_scope === 'selected' ? $recipients : [],
            ['subscription_id' => TenantContext::subscriptionId()],
        );

        return redirect()->route('admin.dues.types.index')->with('success', 'Jenis tagihan berhasil dibuat.');
    }

    public function edit(DuesType $duesType): View
    {
        $type = $duesType->load('users');
        $citizens = User::forCurrentTenant()->where('role', 'warga')->orderBy('name')->get(['id', 'name', 'nik']);

        return view('admin.dues.types.form', compact('type', 'citizens'));
    }

    public function update(Request $request, DuesType $duesType): RedirectResponse
    {
        $validated = $this->validatedType($request, $duesType);
        $recipients = $validated['recipients'] ?? [];
        unset($validated['recipients']);
        $duesType->update([
            ...$validated,
            'is_active' => $request->boolean('is_active'),
        ]);
        $duesType->users()->syncWithPivotValues(
            $duesType->target_scope === 'selected' ? $recipients : [],
            ['subscription_id' => TenantContext::subscriptionId()],
        );

        return redirect()->route('admin.dues.types.index')->with('success', 'Jenis tagihan berhasil diperbarui.');
    }

    public function toggle(DuesType $duesType): RedirectResponse
    {
        $duesType->update(['is_active' => ! $duesType->is_active]);

        return back()->with('success', 'Status penerbitan jenis tagihan berhasil diperbarui.');
    }

    private function validatedType(Request $request, ?DuesType $type = null): array
    {
        $period = $request->input('period');
        $recipients = $request->input('target_scope') === 'selected'
            ? ['required', 'array', 'min:1']
            : ['nullable', 'array'];

        return $request->validate([
            'name' => [
                'required',
                'string',
                'max:150',
                Rule::unique('dues_types', 'name')
                    ->where('subscription_id', TenantContext::subscriptionId())
                    ->ignore($type?->id),
            ],
            'description' => ['nullable', 'string', 'max:2000'],
            'amount' => ['required', 'integer', 'min:1', 'max:1000000000'],
            'period' => ['required', Rule::in(['weekly', 'monthly', 'yearly'])],
            'due_day' => [
                'required',
                'integer',
                function (string $attribute, mixed $value, \Closure $fail) use ($period): void {
                    $maximum = $period === 'weekly' ? 7 : 28;
                    if ((int) $value < 1 || (int) $value > $maximum) {
                        $fail($period === 'weekly'
                            ? 'Hari jatuh tempo mingguan harus antara 1 (Senin) dan 7 (Minggu).'
                            : 'Tanggal jatuh tempo bulanan/tahunan harus antara 1 dan 28.');
                    }
                },
            ],
            'due_month' => ['nullable', 'required_if:period,yearly', 'integer', 'between:1,12'],
            'target_scope' => ['required', Rule::in(['all', 'selected'])],
            'recipients' => $recipients,
            'recipients.*' => [
                'integer',
                'distinct',
                Rule::exists('users', 'id')->where(fn ($query) => $query
                    ->where('role', 'warga')
                    ->where('subscription_id', TenantContext::subscriptionId())),
            ],
            'is_active' => ['nullable', 'boolean'],
        ]);
    }
}
