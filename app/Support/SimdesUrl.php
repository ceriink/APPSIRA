<?php

namespace App\Support;

use App\Models\Subscription;
use Illuminate\Http\Request;

final class SimdesUrl
{
    public static function forHost(Request $request, string $host): string
    {
        $scheme = $request->getScheme();
        $port = $request->getPort();
        $defaultPort = ($scheme === 'http' && $port === 80) || ($scheme === 'https' && $port === 443);

        return $scheme.'://'.$host.($defaultPort ? '' : ':'.$port);
    }

    public static function marketingBase(Request $request): string
    {
        return self::forHost($request, config('simdes.tenant_domain'));
    }

    public static function tenantHost(Subscription $subscription): string
    {
        return $subscription->tenant_slug.'.'.config('simdes.tenant_domain');
    }
}
