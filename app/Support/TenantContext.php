<?php

namespace App\Support;

use App\Models\Subscription;
use Closure;
use Illuminate\Http\Request;

final class TenantContext
{
    private static bool $hasOverride = false;

    private static ?int $override = null;

    public static function subscriptionId(): ?int
    {
        if (self::$hasOverride) {
            return self::$override;
        }

        $request = request();

        if (! $request instanceof Request) {
            return null;
        }

        if ($request->attributes->has('current_subscription_id')) {
            return $request->attributes->get('current_subscription_id');
        }

        $subscription = $request->attributes->get('tenant_subscription');
        if ($subscription instanceof Subscription) {
            $id = (int) $subscription->getKey();
            $request->attributes->set('current_subscription_id', $id);

            return $id;
        }

        $host = strtolower($request->getHost());
        $tenantDomain = strtolower((string) config('simdes.tenant_domain'));
        $tenantSuffix = '.'.$tenantDomain;

        if (str_ends_with($host, $tenantSuffix)) {
            $slug = substr($host, 0, -strlen($tenantSuffix));
            $id = $slug !== ''
                ? Subscription::query()->where('tenant_slug', $slug)->value('id')
                : null;

            $request->attributes->set('current_subscription_id', $id === null ? 0 : (int) $id);

            return $id === null ? 0 : (int) $id;
        }

        $user = $request->user();
        $id = $user?->getAttribute('subscription_id');

        if ($id === null && $user) {
            $id = $user->subscription?->getKey();
        }

        $request->attributes->set('current_subscription_id', $id === null ? null : (int) $id);

        return $id === null ? null : (int) $id;
    }

    public static function runFor(?int $subscriptionId, Closure $callback): mixed
    {
        $previousOverride = self::$override;
        $previousHasOverride = self::$hasOverride;
        self::$override = $subscriptionId;
        self::$hasOverride = true;

        try {
            return $callback();
        } finally {
            self::$override = $previousOverride;
            self::$hasOverride = $previousHasOverride;
        }
    }
}
