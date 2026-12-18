<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\Subscription;
use App\Support\SimdesUrl;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $subscription = $request->user()->subscription ?? $request->user()->tenantSubscription;

        if ($subscription instanceof Subscription) {
            $tenantHost = SimdesUrl::tenantHost($subscription);

            if (strtolower($request->getHost()) !== strtolower($tenantHost)) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->away(SimdesUrl::forHost($request, $tenantHost).'/login');
            }

            if ($subscription->status === 'PENDING') {
                return redirect()->route('tenant.subscription.payment', ['tenant' => $subscription->tenant_slug]);
            }

            if ($subscription->status === 'EXPIRED') {
                return redirect()->route('tenant.subscription.renewal', ['tenant' => $subscription->tenant_slug]);
            }
        }

        return redirect(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
