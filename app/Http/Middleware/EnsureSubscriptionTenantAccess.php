<?php

namespace App\Http\Middleware;

use App\Support\SimdesUrl;
use App\Support\TenantContext;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSubscriptionTenantAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $subscription = $user?->subscription ?? $user?->tenantSubscription;

        if (! $subscription) {
            abort_if(TenantContext::subscriptionId() !== null, 404);

            return $next($request);
        }

        abort_unless((int) $user->subscription_id === (int) $subscription->id, 403);

        if ($subscription->status === 'ACTIVE_DEMO' && $subscription->expires_at?->isPast()) {
            $subscription->update([
                'status' => 'EXPIRED',
                'activation_status' => 'EXPIRED',
            ]);
        }

        $tenantHost = SimdesUrl::tenantHost($subscription);

        if (strtolower($request->getHost()) !== strtolower($tenantHost)) {
            return redirect()->away(SimdesUrl::forHost($request, $tenantHost).'/login');
        }

        if ($subscription->status === 'PENDING') {
            return redirect()->route('tenant.subscription.payment', ['tenant' => $subscription->tenant_slug]);
        }

        if ($subscription->status === 'EXPIRED') {
            return redirect()->route('tenant.subscription.renewal', ['tenant' => $subscription->tenant_slug]);
        }

        abort_unless($subscription->status === 'ACTIVE_DEMO', 403);

        return $next($request);
    }
}
