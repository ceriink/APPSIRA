<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use App\Support\SimdesUrl;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TenantHomeController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $subscription = $this->subscription($request);

        if (in_array($subscription->status, ['PENDING', 'FAILED_DEMO', 'CANCELLED_DEMO'], true)) {
            return redirect()->route('tenant.subscription.payment', ['tenant' => $subscription->tenant_slug]);
        }

        if ($subscription->status === 'EXPIRED') {
            return view('marketing.subscription.renewal', [
                'subscription' => $subscription,
                'marketingUrl' => SimdesUrl::marketingBase($request),
            ]);
        }

        if ($subscription->status !== 'ACTIVE_DEMO') {
            abort(404);
        }

        if (Auth::check() && (int) Auth::id() === (int) $subscription->user_id) {
            return redirect('/dashboard');
        }

        return view('auth.tenant-entry', compact('subscription'));
    }

    public function renewal(Request $request): View
    {
        $subscription = $this->subscription($request);

        abort_unless($subscription->status === 'EXPIRED', 404);

        return view('marketing.subscription.renewal', [
            'subscription' => $subscription,
            'marketingUrl' => SimdesUrl::marketingBase($request),
        ]);
    }

    private function subscription(Request $request): Subscription
    {
        $subscription = $request->attributes->get('tenant_subscription');

        abort_unless($subscription instanceof Subscription, 404);

        return $subscription;
    }
}
