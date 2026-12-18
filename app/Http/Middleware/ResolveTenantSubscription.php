<?php

namespace App\Http\Middleware;

use App\Models\Subscription;
use App\Support\SimdesUrl;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ResolveTenantSubscription
{
    public function handle(Request $request, Closure $next): Response
    {
        $slug = $request->route('tenant');
        $subscription = Subscription::query()
            ->where('tenant_slug', $slug)
            ->firstOrFail();

        $tenantHost = SimdesUrl::tenantHost($subscription);

        if (app()->environment(['local', 'testing']) && $subscription->tenant_domain !== $tenantHost) {
            $subscription->update(['tenant_domain' => $tenantHost]);
        }

        if ($subscription->status === 'ACTIVE_DEMO' && $subscription->expires_at?->isPast()) {
            $subscription->update([
                'status' => 'EXPIRED',
                'activation_status' => 'EXPIRED',
            ]);
        }

        $request->attributes->set('tenant_subscription', $subscription->load('latestDemoTransaction'));

        return $next($request);
    }
}
