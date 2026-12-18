<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use App\Models\SubscriptionDemoTransaction;
use App\Models\User;
use App\Support\SimdesUrl;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SubscriptionController extends Controller
{
    public function create(Request $request): View|RedirectResponse
    {
        $selection = $this->packageSelection(
            $request->query('plan', $request->query('paket')),
            $request->query('period', $request->query('periode'))
        );

        if ($selection === null) {
            return redirect()->to(route('home').'#harga')
                ->with('error', 'Pilih paket dan periode langganan terlebih dahulu.');
        }

        $request->session()->put('subscription.selection', [
            'plan' => $selection['plan']['slug'],
            'period' => $selection['period'],
        ]);

        return view('marketing.subscription.register', [
            'plan' => $selection['plan'],
            'period' => $selection['period'],
            'periodLabel' => $selection['periodLabel'],
            'price' => $selection['price'],
            'formattedPrice' => $selection['formattedPrice'],
            'tenantDomainSuffix' => config('simdes.tenant_domain'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'tenant_slug' => Str::lower((string) $request->input('tenant_slug')),
            'email' => Str::lower((string) $request->input('email')),
            'username' => Str::lower((string) $request->input('username')),
        ]);

        $selection = $this->packageSelection($request->input('plan'), $request->input('period'));
        $priorSelection = $request->session()->get('subscription.selection');

        if (
            $selection === null ||
            ! is_array($priorSelection) ||
            ($priorSelection['plan'] ?? null) !== $selection['plan']['slug'] ||
            ($priorSelection['period'] ?? null) !== $selection['period']
        ) {
            return redirect()->to(route('home').'#harga')
                ->with('error', 'Pilih paket dan periode langganan terlebih dahulu.');
        }

        $validator = Validator::make($request->all(), [
            'territory_name' => ['required', 'string', 'max:150'],
            'territory_type' => ['required', Rule::in(['RT', 'RW', 'Perumahan', 'Desa/Kelurahan'])],
            'street_address' => ['required', 'string', 'max:300'],
            'village' => ['required', 'string', 'max:150'],
            'district' => ['required', 'string', 'max:150'],
            'regency' => ['required', 'string', 'max:150'],
            'province' => ['required', 'string', 'max:150'],
            'territory_details' => ['nullable', 'string', 'max:1000'],
            'tenant_slug' => [
                'required',
                'string',
                'min:3',
                'max:63',
                'regex:/^[a-z0-9](?:[a-z0-9-]*[a-z0-9])?$/',
                Rule::unique('subscriptions', 'tenant_slug'),
            ],
            'administrator_name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email:rfc', 'max:255', 'lowercase', Rule::unique('users', 'email')],
            'whatsapp' => ['required', 'string', 'max:25', 'regex:/^[0-9+\s().-]+$/'],
            'username' => ['required', 'string', 'min:3', 'max:30', 'alpha_dash:ascii', 'lowercase', Rule::unique('users', 'username')],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'terms_accepted' => ['accepted'],
        ], [
            'tenant_slug.regex' => 'Slug domain hanya boleh berisi huruf kecil, angka, dan tanda hubung; tidak boleh diawali atau diakhiri tanda hubung.',
            'tenant_slug.unique' => 'Nama subdomain sudah digunakan oleh wilayah lain.',
            'email.unique' => 'Email tersebut sudah digunakan.',
            'username.unique' => 'Username tersebut sudah digunakan.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'terms_accepted.accepted' => 'Anda harus menyetujui Syarat dan Ketentuan serta Kebijakan Privasi SIMDES.',
        ]);

        $validator->after(function ($validator) use ($request): void {
            $email = Str::lower((string) $request->input('email'));
            $username = Str::lower((string) $request->input('username'));

            if ($username !== '' && User::query()->whereRaw('LOWER(username) = ?', [$username])->exists() && ! $validator->errors()->has('username')) {
                $validator->errors()->add('username', 'Username tersebut sudah terdaftar.');
            }

            if ($email !== '' && User::query()->whereRaw('LOWER(username) = ?', [$email])->exists()) {
                $validator->errors()->add('email', 'Email tersebut sudah digunakan sebagai username.');
            }

            if ($username !== '' && User::query()->whereRaw('LOWER(email) = ?', [$username])->exists()) {
                $validator->errors()->add('username', 'Username tersebut sudah digunakan sebagai email.');
            }

            if ($email !== '' && User::query()->whereRaw('LOWER(email) = ?', [$email])->exists()) {
                $validator->errors()->add('email', 'Email tersebut sudah terdaftar.');
            }
        });

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput($request->except(['password', 'password_confirmation']));
        }

        $validated = $validator->validated();
        $tenantSlug = Str::lower($validated['tenant_slug']);
        $tenantDomain = $tenantSlug.'.'.config('simdes.tenant_domain');
        $territoryAddress = implode(', ', [
            $validated['street_address'],
            $validated['village'],
            $validated['district'],
            $validated['regency'],
            $validated['province'],
        ]);

        $subscription = DB::transaction(function () use ($validated, $selection, $tenantSlug, $tenantDomain, $territoryAddress): Subscription {
            $user = User::query()->create([
                'nik' => null,
                'name' => $validated['administrator_name'],
                'email' => Str::lower($validated['email']),
                'username' => Str::lower($validated['username']),
                'password' => Hash::make($validated['password']),
                'phone' => $validated['whatsapp'],
                'address' => $territoryAddress,
                'role' => 'admin',
            ]);

            $subscription = Subscription::query()->create([
                'user_id' => $user->id,
                'territory_name' => $validated['territory_name'],
                'territory_type' => $validated['territory_type'],
                'territory_address' => $territoryAddress,
                'territory_details' => $validated['territory_details'] ?? null,
                'tenant_slug' => $tenantSlug,
                'tenant_domain' => $tenantDomain,
                'plan' => $selection['plan']['slug'],
                'period' => $selection['period'],
                'price_amount' => $selection['price'],
                'status' => 'PENDING',
            ]);
            $user->update(['subscription_id' => $subscription->id]);

            $subscription->demoTransactions()->create([
                'transaction_id' => $this->newTransactionId(),
                'amount' => $selection['price'],
                'payment_method' => null,
                'status' => 'PENDING_DEMO',
            ]);

            return $subscription;
        });

        $request->session()->forget('subscription.selection');

        return redirect()->route('tenant.subscription.payment', ['tenant' => $subscription->tenant_slug])
            ->with('success', 'Pendaftaran wilayah berhasil disimpan. Lanjutkan simulasi pembayaran.');
    }

    public function payment(Request $request): View|RedirectResponse
    {
        $subscription = $this->subscription($request);

        if ($subscription->status === 'ACTIVE_DEMO') {
            return redirect()->route('tenant.subscription.complete', ['tenant' => $subscription->tenant_slug]);
        }

        if ($subscription->status === 'EXPIRED') {
            return redirect()->route('tenant.subscription.renewal', ['tenant' => $subscription->tenant_slug]);
        }

        abort_unless($subscription->status === 'PENDING', 404);
        $transaction = $subscription->latestDemoTransaction()->firstOrFail();

        return view('marketing.subscription.payment', $this->viewData($subscription, $transaction));
    }

    public function selectPaymentMethod(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'payment_method' => ['required', Rule::in(['qris', 'virtual_account', 'ewallet', 'bank_transfer'])],
        ]);
        $subscription = $this->subscription($request);

        abort_unless($subscription->status === 'PENDING', 404);
        $transaction = $subscription->latestDemoTransaction()->firstOrFail();

        if (in_array($transaction->status, ['FAILED_DEMO', 'CANCELLED_DEMO'], true)) {
            $transaction = $subscription->demoTransactions()->create([
                'transaction_id' => $this->newTransactionId(),
                'amount' => $subscription->price_amount,
                'payment_method' => $validated['payment_method'],
                'status' => 'PENDING_DEMO',
            ]);
        } elseif ($transaction->status === 'PENDING_DEMO') {
            $transaction->update(['payment_method' => $validated['payment_method']]);
        } else {
            return redirect()->route('tenant.subscription.status', ['tenant' => $subscription->tenant_slug]);
        }

        return redirect()->route('tenant.subscription.payment.instructions', ['tenant' => $subscription->tenant_slug]);
    }

    public function instructions(Request $request): View|RedirectResponse
    {
        $subscription = $this->subscription($request);
        $transaction = $subscription->latestDemoTransaction()->firstOrFail();

        if ($subscription->status !== 'PENDING' || $transaction->status !== 'PENDING_DEMO' || $transaction->payment_method === null) {
            return redirect()->route('tenant.subscription.status', ['tenant' => $subscription->tenant_slug]);
        }

        return view('marketing.subscription.instructions', $this->viewData($subscription, $transaction));
    }

    public function simulatePayment(Request $request): RedirectResponse
    {
        $subscription = $this->subscription($request);
        $transaction = $subscription->latestDemoTransaction()->firstOrFail();

        if ($transaction->payment_method === null) {
            return redirect()->route('tenant.subscription.payment', ['tenant' => $subscription->tenant_slug])
                ->with('error', 'Pilih metode pembayaran simulasi terlebih dahulu.');
        }

        $paid = DB::transaction(function () use ($subscription, $transaction): bool {
            $lockedSubscription = Subscription::query()->whereKey($subscription->id)->lockForUpdate()->firstOrFail();
            $lockedTransaction = SubscriptionDemoTransaction::query()->whereKey($transaction->id)->lockForUpdate()->firstOrFail();

            if ($lockedSubscription->status !== 'PENDING' || $lockedTransaction->status !== 'PENDING_DEMO') {
                return false;
            }

            $paidAt = now();
            $lockedTransaction->update([
                'status' => 'PAID_DEMO',
                'paid_at' => $paidAt,
            ]);
            $lockedSubscription->update([
                'status' => 'ACTIVE_DEMO',
                'activation_status' => 'ACTIVE_DEMO',
                'activated_at' => $paidAt,
                'expires_at' => $paidAt->copy()->addMonths($lockedSubscription->period === 'monthly' ? 1 : 12),
            ]);

            return true;
        });

        if (! $paid) {
            return redirect()->route('tenant.subscription.status', ['tenant' => $subscription->tenant_slug]);
        }

        return redirect()->route('tenant.subscription.complete', ['tenant' => $subscription->tenant_slug]);
    }

    public function simulateFailure(Request $request): RedirectResponse
    {
        return $this->finishWithDemoStatus($request, 'FAILED_DEMO');
    }

    public function cancelSimulation(Request $request): RedirectResponse
    {
        return $this->finishWithDemoStatus($request, 'CANCELLED_DEMO');
    }

    public function status(Request $request): View|RedirectResponse
    {
        $subscription = $this->subscription($request);
        $transaction = $subscription->latestDemoTransaction()->firstOrFail();

        return view('marketing.subscription.status', $this->viewData($subscription, $transaction));
    }

    public function demoComplete(Request $request): View|RedirectResponse
    {
        $subscription = $this->subscription($request);

        if ($subscription->status === 'EXPIRED') {
            return redirect()->route('tenant.subscription.renewal', ['tenant' => $subscription->tenant_slug]);
        }

        abort_unless(
            $subscription->status === 'ACTIVE_DEMO' &&
            $subscription->activation_status === 'ACTIVE_DEMO',
            404
        );

        $transaction = $subscription->latestDemoTransaction()->firstOrFail();
        abort_unless($transaction->status === 'PAID_DEMO', 404);

        return view('marketing.subscription.demo-complete', $this->viewData($subscription, $transaction));
    }

    private function finishWithDemoStatus(Request $request, string $status): RedirectResponse
    {
        $subscription = $this->subscription($request);
        $transaction = $subscription->latestDemoTransaction()->firstOrFail();

        if ($subscription->status === 'PENDING' && $transaction->status === 'PENDING_DEMO') {
            $transaction->update(['status' => $status]);
        }

        return redirect()->route('tenant.subscription.status', ['tenant' => $subscription->tenant_slug]);
    }

    private function subscription(Request $request): Subscription
    {
        $subscription = $request->attributes->get('tenant_subscription');

        abort_unless($subscription instanceof Subscription, 404);

        return $subscription;
    }

    private function packageSelection(?string $slug, ?string $period): ?array
    {
        if (! in_array($period, ['monthly', 'yearly'], true)) {
            return null;
        }

        $plan = collect(config('simdes.plans'))->firstWhere('slug', $slug);
        $priceKey = $period === 'monthly' ? 'monthly_price' : 'yearly_price';
        $price = $plan[$priceKey] ?? null;

        if ($plan === null || ($price !== null && (! is_int($price) || $price <= 0))) {
            return null;
        }

        return [
            'plan' => $plan,
            'period' => $period,
            'periodLabel' => $period === 'monthly' ? 'Bulanan' : 'Tahunan',
            'price' => $price,
            'formattedPrice' => $price === null ? 'Belum ditetapkan' : 'Rp'.number_format($price, 0, ',', '.'),
        ];
    }

    private function viewData(Subscription $subscription, SubscriptionDemoTransaction $transaction): array
    {
        $plan = collect(config('simdes.plans'))->firstWhere('slug', $subscription->plan);
        abort_if($plan === null, 404);

        $periodLabel = $subscription->period === 'monthly' ? 'Bulanan' : 'Tahunan';
        $status = [
            'PENDING_DEMO' => 'PENDING',
            'PAID_DEMO' => 'PAID',
            'FAILED_DEMO' => 'FAILED',
            'CANCELLED_DEMO' => 'CANCELLED',
        ][$transaction->status] ?? 'PENDING';

        return [
            'plan' => $plan,
            'period' => $subscription->period,
            'periodLabel' => $periodLabel,
            'price' => $subscription->price_amount,
            'formattedPrice' => $subscription->price_amount === null
                ? 'Belum ditetapkan'
                : 'Rp'.number_format($subscription->price_amount, 0, ',', '.'),
            'subscription' => $subscription,
            'transaction' => $transaction,
            'marketingUrl' => SimdesUrl::marketingBase(request()),
            'order' => [
                'transaction_id' => $transaction->transaction_id,
                'payment_method' => $transaction->payment_method,
                'status' => $status,
                'customer_name' => $subscription->user->name,
                'area_name' => $subscription->territory_name,
                'created_at' => $transaction->created_at,
                'paid_at' => $transaction->paid_at,
                'activated_at' => $subscription->activated_at,
                'activation_status' => $subscription->activation_status,
            ],
        ];
    }

    private function newTransactionId(): string
    {
        return 'SIM-DEMO-'.now()->format('Ymd').'-'.Str::upper(Str::random(8));
    }
}
