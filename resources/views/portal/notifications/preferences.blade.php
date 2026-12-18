<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-black text-slate-900">Preferensi notifikasi</h2>
            <p class="mt-1 text-sm text-slate-500">Pilih informasi yang ingin diterima di aplikasi dan perangkat Anda.</p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-50 py-8">
        <div class="mx-auto max-w-4xl space-y-6 px-4 sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-semibold text-emerald-800" role="status">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800" role="alert">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('portal.notifications.preferences.update') }}" class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm">
                @csrf
                @method('PUT')
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-slate-50 text-left text-xs font-bold uppercase tracking-wide text-slate-500">
                            <tr><th class="px-5 py-4">Jenis informasi</th><th class="px-5 py-4 text-center">In-app</th><th class="px-5 py-4 text-center">Web Push</th></tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($categories as $category => $label)
                                @php $preference = $preferences->get($category); @endphp
                                <tr>
                                    <th scope="row" class="px-5 py-4 text-left font-semibold text-slate-800">{{ $label }}</th>
                                    <td class="px-5 py-4 text-center">
                                        <input type="hidden" name="preferences[{{ $category }}][in_app]" value="0">
                                        <input type="checkbox" name="preferences[{{ $category }}][in_app]" value="1" @checked($preference?->in_app_enabled ?? true) aria-label="Notifikasi in-app untuk {{ $label }}" class="rounded border-slate-300 text-emerald-700 focus:ring-emerald-700">
                                    </td>
                                    <td class="px-5 py-4 text-center">
                                        <input type="hidden" name="preferences[{{ $category }}][push]" value="0">
                                        <input type="checkbox" name="preferences[{{ $category }}][push]" value="1" @checked($preference?->push_enabled ?? true) aria-label="Web Push untuk {{ $label }}" class="rounded border-slate-300 text-emerald-700 focus:ring-emerald-700">
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 p-5">
                    <a href="{{ route('portal.notifications.index') }}" class="rounded-xl bg-slate-100 px-4 py-2.5 text-sm font-bold text-slate-700 hover:bg-slate-200">Kembali ke notifikasi</a>
                    <button class="rounded-xl bg-emerald-800 px-5 py-2.5 text-sm font-bold text-white hover:bg-emerald-900" data-loading-label="Menyimpan...">Simpan preferensi</button>
                </div>
            </form>

            <section class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
                <h3 class="font-extrabold text-slate-900">Persetujuan Web Push</h3>
                <p class="mt-2 text-sm leading-6 text-slate-600">Web Push hanya dikirim setelah Anda mengizinkan notifikasi pada peramban dan mengaktifkan perangkat dari portal. Preferensi per kategori di atas tetap berlaku.</p>
                <p class="mt-2 text-xs font-semibold {{ $hasPushSubscription ? 'text-emerald-700' : 'text-slate-500' }}">{{ $hasPushSubscription ? 'Perangkat ini terdaftar untuk menerima Web Push.' : 'Belum ada perangkat yang terdaftar untuk Web Push.' }}</p>
                <div class="mt-4 flex flex-wrap items-center gap-3">
                    <a href="{{ route('portal.home') }}" class="rounded-xl border border-emerald-200 px-4 py-2 text-sm font-bold text-emerald-800 hover:bg-emerald-50">Buka portal untuk mengaktifkan</a>
                    <button id="disable-push" type="button" @disabled(! $hasPushSubscription) class="rounded-xl border border-rose-200 px-4 py-2 text-sm font-bold text-rose-700 hover:bg-rose-50 disabled:cursor-not-allowed disabled:opacity-50">Nonaktifkan Web Push di perangkat ini</button>
                    <p id="push-preference-status" class="text-sm text-slate-600" role="status"></p>
                </div>
            </section>
        </div>
    </div>

    <script>
        const disablePushButton = document.getElementById('disable-push');
        const pushPreferenceStatus = document.getElementById('push-preference-status');

        disablePushButton.addEventListener('click', async () => {
            disablePushButton.disabled = true;
            disablePushButton.textContent = 'Menonaktifkan...';

            try {
                const registration = await navigator.serviceWorker.getRegistration();
                const subscription = await registration?.pushManager.getSubscription();
                if (!subscription) {
                    pushPreferenceStatus.textContent = 'Belum ada langganan Web Push pada perangkat ini.';
                    return;
                }

                const response = await fetch(@json(route('push-subscriptions.destroy')), {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({endpoint: subscription.endpoint}),
                });
                if (!response.ok) {
                    throw new Error('Langganan perangkat belum dapat dihapus. Silakan coba kembali.');
                }

                await subscription.unsubscribe();
                pushPreferenceStatus.textContent = 'Web Push telah dinonaktifkan pada perangkat ini.';
            } catch (error) {
                pushPreferenceStatus.textContent = error.message || 'Web Push gagal dinonaktifkan.';
            } finally {
                disablePushButton.disabled = false;
                disablePushButton.textContent = 'Nonaktifkan Web Push di perangkat ini';
            }
        });
    </script>
</x-app-layout>
