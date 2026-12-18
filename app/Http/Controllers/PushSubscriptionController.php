<?php

namespace App\Http\Controllers;

use App\Models\PushSubscription;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PushSubscriptionController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        abort_unless(config('webpush.public_key') && config('webpush.private_key'), 503, 'Web Push belum dikonfigurasi.');

        $validated = $request->validate([
            'endpoint' => [
                'required',
                'string',
                'max:2048',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    $parts = parse_url($value);
                    $host = strtolower($parts['host'] ?? '');
                    $allowedHosts = [
                        'fcm.googleapis.com',
                        'web.push.apple.com',
                        'notify.windows.com',
                    ];
                    $allowed = in_array($host, $allowedHosts, true)
                        || str_ends_with($host, '.notify.windows.com')
                        || str_ends_with($host, '.push.services.mozilla.com');

                    if (($parts['scheme'] ?? null) !== 'https' || ! $allowed) {
                        $fail('Endpoint notifikasi tidak didukung.');
                    }
                },
            ],
            'keys.p256dh' => ['required', 'string', 'max:512'],
            'keys.auth' => ['required', 'string', 'max:512'],
            'contentEncoding' => ['nullable', 'in:aes128gcm,aesgcm'],
        ]);

        $endpoint = $validated['endpoint'];

        PushSubscription::updateOrCreate(
            ['endpoint_hash' => hash('sha256', $endpoint)],
            [
                'user_id' => $request->user()->id,
                'endpoint' => $endpoint,
                'public_key' => $validated['keys']['p256dh'],
                'auth_token' => $validated['keys']['auth'],
                'content_encoding' => $validated['contentEncoding'] ?? 'aes128gcm',
            ],
        );

        return response()->json(['message' => 'Notifikasi perangkat berhasil diaktifkan.']);
    }

    public function destroy(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'endpoint' => ['required', 'string', 'max:2048'],
        ]);

        PushSubscription::where('user_id', $request->user()->id)
            ->where('endpoint_hash', hash('sha256', $validated['endpoint']))
            ->delete();

        return response()->json(['message' => 'Notifikasi perangkat berhasil dinonaktifkan.']);
    }
}
