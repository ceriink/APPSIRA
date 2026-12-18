<?php

namespace Tests\Feature;

use App\Models\Subscription;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SubscriptionFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_selected_package_and_period_are_carried_into_the_registration_form(): void
    {
        $this->get(route('subscription.register', ['paket' => 'enterprise', 'periode' => 'yearly']))
            ->assertOk()
            ->assertSee('Paket Enterprise')
            ->assertSee('Tahunan')
            ->assertSee('name="plan" value="enterprise"', false)
            ->assertSee('name="period" value="yearly"', false);
    }

    public function test_marketing_landing_navbar_includes_section_navigation_and_login(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Beranda')
            ->assertSee('id="primary-nav"', false)
            ->assertSee('>Fitur</a>', false)
            ->assertSee('>Harga</a>', false)
            ->assertSee('>Tentang Kami</a>', false)
            ->assertSee('>FAQ</a>', false)
            ->assertSee('class="nav-login button button-outline button-small"', false)
            ->assertSee('>Masuk</a>', false);

        $this->get(route('login'))->assertOk();
        $this->get(route('subscription.register', ['paket' => 'basic', 'periode' => 'monthly']))->assertOk();
    }

    public function test_marketing_cta_keeps_only_the_centered_link_to_pricing(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Mulai Digitalisasi Administrasi Wilayahmu Bersama SIMDES.')
            ->assertSee('Kelola administrasi dan pelayanan masyarakat dengan lebih mudah melalui satu platform digital.')
            ->assertSee('<span class="cta-mark"><i data-lucide="leaf"></i></span>', false)
            ->assertSee('<a class="button button-transparent" href="#harga">Lihat Paket</a>', false)
            ->assertDontSee('Daftar Sekarang')
            ->assertSee('Pilih Paket');
    }

    public function test_all_package_prices_are_configured_and_displayed_for_both_periods(): void
    {
        $prices = [
            'basic' => ['monthly' => 50000, 'yearly' => 550000],
            'pro' => ['monthly' => 100000, 'yearly' => 1100000],
            'enterprise' => ['monthly' => 150000, 'yearly' => 1650000],
        ];
        $configuredPlans = collect(config('simdes.plans'))->keyBy('slug');

        $landingPage = $this->get(route('home'));
        $landingPage
            ->assertOk()
            ->assertDontSee('Harga segera diumumkan');

        foreach ($prices as $plan => $periods) {
            foreach ($periods as $period => $price) {
                $formattedPrice = 'Rp'.number_format($price, 0, ',', '.');
                $tenantSlug = "rt-{$plan}-{$period}";

                $this->assertSame($price, $configuredPlans[$plan]["{$period}_price"]);
                $landingPage->assertSee($formattedPrice, false);
                $this->get(route('subscription.register', ['paket' => $plan, 'periode' => $period]))
                    ->assertOk()
                    ->assertSee($formattedPrice)
                    ->assertSee($period === 'monthly' ? '/ bulan' : '/ tahun');

                $this->post(route('subscription.register.store'), array_merge(
                    $this->registrationData($tenantSlug),
                    ['plan' => $plan, 'period' => $period],
                ))->assertRedirect(route('tenant.subscription.payment', ['tenant' => $tenantSlug]));

                $subscription = Subscription::query()->where('tenant_slug', $tenantSlug)->firstOrFail();
                $this->assertSame($price, $subscription->price_amount);
                $this->assertSame($price, $subscription->latestDemoTransaction()->firstOrFail()->amount);
            }
        }
    }

    public function test_yearly_price_is_preserved_in_demo_payment_and_confirmation(): void
    {
        $this->get(route('subscription.register', ['paket' => 'enterprise', 'periode' => 'yearly']))
            ->assertOk()
            ->assertSee('Rp1.650.000');

        $response = $this->post(route('subscription.register.store'), array_merge(
            $this->registrationData(),
            ['plan' => 'enterprise', 'period' => 'yearly'],
        ));
        $subscription = Subscription::query()->where('tenant_slug', 'rt-demo')->firstOrFail();
        $response->assertRedirect(route('tenant.subscription.payment', ['tenant' => 'rt-demo']));
        $this->assertSame(1650000, $subscription->price_amount);

        $this->get(route('tenant.subscription.payment', ['tenant' => 'rt-demo']))
            ->assertOk()
            ->assertSee('Rp1.650.000');

        $this->post(route('tenant.subscription.payment.method', ['tenant' => 'rt-demo']), [
            'payment_method' => 'qris',
        ])->assertRedirect(route('tenant.subscription.payment.instructions', ['tenant' => 'rt-demo']));

        $this->get(route('tenant.subscription.payment.instructions', ['tenant' => 'rt-demo']))
            ->assertOk()
            ->assertSee('Rp1.650.000');

        $this->post(route('tenant.subscription.payment.simulate', ['tenant' => 'rt-demo']))
            ->assertRedirect(route('tenant.subscription.complete', ['tenant' => 'rt-demo']));

        $this->get(route('tenant.subscription.complete', ['tenant' => 'rt-demo']))
            ->assertOk()
            ->assertSee('Rp1.650.000');
    }

    public function test_registration_persists_admin_subscription_and_demo_transaction(): void
    {
        $this->get(route('subscription.register', ['paket' => 'pro', 'periode' => 'monthly']))
            ->assertOk()
            ->assertSee('name="tenant_slug"', false)
            ->assertSee('name="terms_accepted"', false)
            ->assertSee('data-password-toggle="password"', false)
            ->assertSee('data-lucide="eye"', false)
            ->assertSee('data-lucide="eye-off"', false)
            ->assertSee('data-password-toggle="password_confirmation"', false)
            ->assertDontSee('>Tampilkan</button>', false)
            ->assertDontSee('name="administrator_nik"', false);

        $response = $this->post(route('subscription.register.store'), $this->registrationData());
        $subscription = Subscription::query()->where('tenant_slug', 'rt-demo')->firstOrFail();

        $response->assertRedirect(route('tenant.subscription.payment', ['tenant' => 'rt-demo']));
        $this->assertDatabaseHas('users', [
            'nik' => null,
            'name' => 'Pengelola Demo',
            'email' => 'demo@example.test',
            'username' => 'pengelola-demo',
            'role' => 'admin',
        ]);
        $this->assertTrue(Hash::check('demo-password-123', $subscription->user->password));
        $this->assertSame('PENDING', $subscription->status);
        $this->assertSame('rt-demo.'.config('simdes.tenant_domain'), $subscription->tenant_domain);
        $this->assertSame(
            'Jl. Merdeka No. 1, Desa Makmur, Kecamatan Sejahtera, Kabupaten Contoh, Provinsi Contoh',
            $subscription->territory_address,
        );
        $this->assertSame($subscription->territory_address, $subscription->user->address);
        $this->assertSame('pro', $subscription->plan);
        $this->assertSame(100000, $subscription->price_amount);
        $this->assertDatabaseHas('subscription_demo_transactions', [
            'subscription_id' => $subscription->id,
            'amount' => 100000,
            'status' => 'PENDING_DEMO',
            'payment_method' => null,
        ]);
    }

    public function test_registration_validates_territory_admin_and_account_fields(): void
    {
        $this->get(route('subscription.register', ['paket' => 'pro', 'periode' => 'monthly']))
            ->assertOk();

        $response = $this->from(route('subscription.register', ['paket' => 'pro', 'periode' => 'monthly']))
            ->post(route('subscription.register.store'), [
                'plan' => 'pro',
                'period' => 'monthly',
                'territory_name' => '',
                'territory_type' => 'Kecamatan',
                'street_address' => '',
                'village' => '',
                'district' => '',
                'regency' => '',
                'province' => '',
                'tenant_slug' => 'INVALID SLUG',
                'administrator_name' => '',
                'email' => 'not-an-email',
                'whatsapp' => 'invalid',
                'username' => 'x',
                'password' => 'short',
                'password_confirmation' => 'different',
                'terms_accepted' => '0',
            ]);

        $response->assertSessionHasErrors([
            'territory_name',
            'territory_type',
            'street_address',
            'village',
            'district',
            'regency',
            'province',
            'tenant_slug',
            'administrator_name',
            'email',
            'whatsapp',
            'username',
            'password',
            'terms_accepted',
        ]);
        $this->assertArrayNotHasKey('password', session('_old_input', []));
        $this->assertArrayNotHasKey('password_confirmation', session('_old_input', []));
        $this->assertDatabaseCount('users', 0);
        $this->assertDatabaseCount('subscriptions', 0);
    }

    public function test_registration_rejects_an_existing_subdomain_email_and_username(): void
    {
        $this->get(route('subscription.register', ['paket' => 'pro', 'periode' => 'monthly']))
            ->assertOk();
        $this->post(route('subscription.register.store'), $this->registrationData())
            ->assertRedirect(route('tenant.subscription.payment', ['tenant' => 'rt-demo']));

        $this->get(route('subscription.register', ['paket' => 'basic', 'periode' => 'monthly']))
            ->assertOk();
        $this->from(route('subscription.register', ['paket' => 'basic', 'periode' => 'monthly']))
            ->post(route('subscription.register.store'), array_merge(
                $this->registrationData('rt-second'),
                ['plan' => 'basic', 'period' => 'monthly', 'tenant_slug' => 'rt-demo'],
            ))
            ->assertSessionHasErrors('tenant_slug');

        $this->get(route('subscription.register', ['paket' => 'basic', 'periode' => 'monthly']))
            ->assertOk();
        $this->from(route('subscription.register', ['paket' => 'basic', 'periode' => 'monthly']))
            ->post(route('subscription.register.store'), array_merge(
                $this->registrationData('rt-third'),
                [
                    'plan' => 'basic',
                    'period' => 'monthly',
                    'email' => 'demo@example.test',
                    'username' => 'pengelola-demo',
                ],
            ))
            ->assertSessionHasErrors(['email', 'username']);

        $this->assertDatabaseCount('subscriptions', 1);
        $this->assertDatabaseCount('users', 1);
    }

    public function test_registration_cannot_start_without_a_valid_package_selection(): void
    {
        $this->post(route('subscription.register.store'), $this->registrationData())
            ->assertRedirect(route('home').'#harga');

        $this->post(route('subscription.register.store'), [
            'plan' => 'unknown',
            'period' => 'monthly',
        ])->assertRedirect(route('home').'#harga');

        $this->get(route('subscription.register'))->assertRedirect(route('home').'#harga');
    }

    public function test_registration_from_ipv4_localhost_redirects_to_local_tenant_subdomain_with_the_active_port(): void
    {
        $this->get('http://127.0.0.1:8000/berlangganan/daftar?paket=pro&periode=monthly')
            ->assertOk();

        $this->post('http://127.0.0.1:8000/berlangganan/daftar', $this->registrationData())
            ->assertRedirect('http://rt-demo.localhost:8000/berlangganan/pembayaran');

        $this->assertDatabaseHas('subscriptions', [
            'tenant_slug' => 'rt-demo',
            'tenant_domain' => 'rt-demo.localhost',
        ]);

        $this->get('http://rt-demo.localhost:8000/berlangganan/pembayaran')
            ->assertOk()
            ->assertSee('SIMULASI PEMBAYARAN');
    }

    public function test_existing_tenant_record_uses_the_configured_local_domain_when_opened_locally(): void
    {
        $subscription = $this->startPendingSubscription();
        $subscription->update(['tenant_domain' => 'rt-demo.desa.id']);

        $this->get('http://rt-demo.localhost:8000/berlangganan/pembayaran')
            ->assertOk();

        $this->assertSame('rt-demo.localhost', $subscription->fresh()->tenant_domain);
    }

    public function test_demo_payment_activates_persistently_and_tenant_home_shows_authentication(): void
    {
        $subscription = $this->startPendingSubscription();
        $tenant = $subscription->tenant_slug;

        $this->get(route('tenant.subscription.payment', ['tenant' => $tenant]))
            ->assertOk()
            ->assertSee('SIMULASI PEMBAYARAN')
            ->assertSee('QRIS')
            ->assertSee('Virtual Account')
            ->assertSee('E-Wallet')
            ->assertSee('Transfer Bank')
            ->assertSee('SIM-DEMO-');

        $this->get(route('tenant.subscription.payment.instructions', ['tenant' => $tenant]))
            ->assertOk()
            ->assertSee('QRIS DEMO · NONAKTIF')
            ->assertSee('jangan membayar');

        $transactionId = $subscription->latestDemoTransaction->transaction_id;
        $this->post(route('tenant.subscription.payment.simulate', ['tenant' => $tenant]))
            ->assertRedirect(route('tenant.subscription.complete', ['tenant' => $tenant]));

        $subscription->refresh();
        $this->assertSame('ACTIVE_DEMO', $subscription->status);
        $this->assertSame('ACTIVE_DEMO', $subscription->activation_status);
        $this->assertNotNull($subscription->expires_at);
        $this->assertDatabaseHas('subscription_demo_transactions', [
            'subscription_id' => $subscription->id,
            'transaction_id' => $transactionId,
            'status' => 'PAID_DEMO',
        ]);

        $this->get(route('tenant.subscription.complete', ['tenant' => $tenant]))
            ->assertOk()
            ->assertSee('Pendaftaran demo selesai')
            ->assertSee('Aktif (Demo)')
            ->assertSee('Login Administrator')
            ->assertSee('Daftar Akun Warga')
            ->assertSee($transactionId);

        $this->get(route('tenant.home', ['tenant' => $tenant]))
            ->assertOk()
            ->assertSee('Selamat datang di SIMDES')
            ->assertSee('Aktif (Demo)')
            ->assertSee('Login Administrator')
            ->assertSee('Daftar Akun Warga');
    }

    public function test_registered_admin_can_log_in_from_the_tenant_domain_and_reach_dashboard(): void
    {
        $subscription = $this->startPendingSubscription();
        $subscription->update([
            'status' => 'ACTIVE_DEMO',
            'activation_status' => 'ACTIVE_DEMO',
            'activated_at' => now(),
            'expires_at' => now()->addMonth(),
        ]);

        $this->post('http://'.$subscription->tenant_domain.'/login', [
            'identifier' => 'demo@example.test',
            'password' => 'demo-password-123',
        ])->assertRedirect('/dashboard');

        $this->get('http://'.$subscription->tenant_domain.'/dashboard')
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_subscriber_dashboard_is_scoped_to_its_registered_tenant_domain(): void
    {
        $subscription = $this->startPendingSubscription();
        $subscription->update([
            'status' => 'ACTIVE_DEMO',
            'activation_status' => 'ACTIVE_DEMO',
            'activated_at' => now(),
            'expires_at' => now()->addMonth(),
        ]);

        $this->actingAs($subscription->user)
            ->get('http://another-area.'.config('simdes.tenant_domain').':8000/dashboard')
            ->assertRedirect('http://rt-demo.'.config('simdes.tenant_domain').':8000/login');
    }

    public function test_demo_payment_methods_are_labeled_and_never_create_real_payment_instructions(): void
    {
        $instructions = [
            'qris' => 'QRIS DEMO · NONAKTIF',
            'virtual_account' => 'VIRTUAL ACCOUNT DEMO · NONAKTIF',
            'ewallet' => 'E-WALLET DEMO · TANPA TAUTAN',
            'bank_transfer' => 'TRANSFER BANK DEMO · TANPA REKENING',
        ];

        foreach ($instructions as $method => $instruction) {
            $subscription = $this->startPendingSubscription($method, 'rt-'.str_replace('_', '-', $method));

            $this->get(route('tenant.subscription.payment.instructions', ['tenant' => $subscription->tenant_slug]))
                ->assertOk()
                ->assertSee($instruction)
                ->assertSee('jangan membayar');
        }
    }

    public function test_failed_and_cancelled_demo_transactions_can_be_retried_without_changing_subscription_status(): void
    {
        $subscription = $this->startPendingSubscription();
        $tenant = $subscription->tenant_slug;
        $firstId = $subscription->latestDemoTransaction->transaction_id;

        $this->post(route('tenant.subscription.payment.fail', ['tenant' => $tenant]))
            ->assertRedirect(route('tenant.subscription.status', ['tenant' => $tenant]));
        $this->get(route('tenant.subscription.status', ['tenant' => $tenant]))
            ->assertOk()
            ->assertSee('Simulasi pembayaran gagal')
            ->assertSee($firstId);
        $this->assertSame('PENDING', $subscription->fresh()->status);
        $this->assertSame('FAILED_DEMO', $subscription->latestDemoTransaction()->firstOrFail()->status);

        $this->post(route('tenant.subscription.payment.method', ['tenant' => $tenant]), [
            'payment_method' => 'ewallet',
        ])->assertRedirect(route('tenant.subscription.payment.instructions', ['tenant' => $tenant]));
        $secondId = $subscription->fresh()->latestDemoTransaction->transaction_id;
        $this->assertNotSame($firstId, $secondId);

        $this->post(route('tenant.subscription.payment.cancel', ['tenant' => $tenant]))
            ->assertRedirect(route('tenant.subscription.status', ['tenant' => $tenant]));
        $this->assertSame('CANCELLED_DEMO', $subscription->latestDemoTransaction()->firstOrFail()->status);

        $this->post(route('tenant.subscription.payment.method', ['tenant' => $tenant]), [
            'payment_method' => 'bank_transfer',
        ])->assertRedirect(route('tenant.subscription.payment.instructions', ['tenant' => $tenant]));
        $this->assertNotSame($secondId, $subscription->fresh()->latestDemoTransaction->transaction_id);
        $this->assertSame('PENDING', $subscription->fresh()->status);
    }

    public function test_expired_demo_subscription_is_persisted_and_routed_to_renewal_page(): void
    {
        $subscription = $this->startPendingSubscription();
        $subscription->update([
            'status' => 'ACTIVE_DEMO',
            'activation_status' => 'ACTIVE_DEMO',
            'activated_at' => now()->subMonths(2),
            'expires_at' => now()->subDay(),
        ]);

        $this->get(route('tenant.home', ['tenant' => $subscription->tenant_slug]))
            ->assertOk()
            ->assertSee('kedaluwarsa.')
            ->assertSee('Kedaluwarsa · DEMO');

        $this->assertSame('EXPIRED', $subscription->fresh()->status);
        $this->assertSame('EXPIRED', $subscription->fresh()->activation_status);
    }

    private function startPendingSubscription(string $method = 'qris', string $tenantSlug = 'rt-demo'): Subscription
    {
        $this->get(route('subscription.register', ['paket' => 'pro', 'periode' => 'monthly']))
            ->assertOk();

        $response = $this->post(route('subscription.register.store'), $this->registrationData($tenantSlug));
        $subscription = Subscription::query()->where('tenant_slug', $tenantSlug)->firstOrFail();
        $response->assertRedirect(route('tenant.subscription.payment', ['tenant' => $subscription->tenant_slug]));

        if ($method !== null) {
            $this->post(route('tenant.subscription.payment.method', ['tenant' => $subscription->tenant_slug]), [
                'payment_method' => $method,
            ])->assertRedirect(route('tenant.subscription.payment.instructions', ['tenant' => $subscription->tenant_slug]));
        }

        return $subscription->fresh();
    }

    private function registrationData(string $tenantSlug = 'rt-demo'): array
    {
        $accountSuffix = str_replace('-', '', $tenantSlug);
        $isDefaultTenant = $tenantSlug === 'rt-demo';

        return [
            'plan' => 'pro',
            'period' => 'monthly',
            'territory_name' => 'RT Demo 01',
            'territory_type' => 'RT',
            'street_address' => 'Jl. Merdeka No. 1',
            'village' => 'Desa Makmur',
            'district' => 'Kecamatan Sejahtera',
            'regency' => 'Kabupaten Contoh',
            'province' => 'Provinsi Contoh',
            'territory_details' => 'Keterangan demo',
            'tenant_slug' => $tenantSlug,
            'administrator_name' => 'Pengelola Demo',
            'email' => $isDefaultTenant ? 'demo@example.test' : $accountSuffix.'@example.test',
            'whatsapp' => '081234567890',
            'username' => $isDefaultTenant ? 'pengelola-demo' : 'pengelola-'.$accountSuffix,
            'password' => 'demo-password-123',
            'password_confirmation' => 'demo-password-123',
            'terms_accepted' => '1',
        ];
    }
}
