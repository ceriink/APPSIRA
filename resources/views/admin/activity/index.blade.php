<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-black text-slate-900">Riwayat aktivitas admin</h2>
            <p class="mt-1 text-sm text-slate-500">Catatan perubahan tanpa menyimpan password atau isi data pribadi dari formulir.</p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-50 py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <form method="GET" action="{{ route('admin.activity.index') }}" class="grid gap-4 rounded-2xl border border-slate-100 bg-white p-5 shadow-sm sm:grid-cols-4">
                <div>
                    <label for="user_id" class="mb-1 block text-sm font-bold text-slate-700">Admin</label>
                    <select id="user_id" name="user_id" class="w-full rounded-xl border-slate-300 text-sm">
                        <option value="">Semua admin</option>
                        @foreach ($admins as $admin)
                            <option value="{{ $admin->id }}" @selected((string) request('user_id') === (string) $admin->id)>{{ $admin->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div><label for="from" class="mb-1 block text-sm font-bold text-slate-700">Dari tanggal</label><input id="from" name="from" type="date" value="{{ request('from') }}" class="w-full rounded-xl border-slate-300 text-sm"></div>
                <div><label for="to" class="mb-1 block text-sm font-bold text-slate-700">Sampai tanggal</label><input id="to" name="to" type="date" value="{{ request('to') }}" class="w-full rounded-xl border-slate-300 text-sm"></div>
                <div class="flex items-end"><button class="w-full rounded-xl bg-emerald-800 px-4 py-2.5 text-sm font-bold text-white hover:bg-emerald-900" data-loading-label="Memuat...">Terapkan filter</button></div>
            </form>

            @if ($errors->any())
                <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800" role="alert">{{ $errors->first() }}</div>
            @endif

            <div class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-slate-50 text-left text-xs font-bold uppercase tracking-wide text-slate-500">
                            <tr><th class="px-5 py-4">Waktu</th><th class="px-5 py-4">Admin</th><th class="px-5 py-4">Aktivitas</th><th class="px-5 py-4">Data terkait</th><th class="px-5 py-4">Status</th></tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($logs as $log)
                                <tr>
                                    <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ $log->created_at->translatedFormat('d M Y H:i') }}</td>
                                    <td class="px-5 py-4 font-semibold text-slate-800">{{ $log->user?->name ?? 'Akun dihapus' }}</td>
                                    <td class="px-5 py-4"><span class="font-bold text-slate-800">{{ $log->method }}</span><span class="ml-2 text-slate-600">{{ $log->action }}</span></td>
                                    <td class="px-5 py-4 text-slate-600">{{ $log->subject_type ? $log->subject_type.' #'.$log->subject_id : '—' }}</td>
                                    <td class="px-5 py-4"><span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-800">{{ $log->status_code }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="p-6"><x-empty-state title="Belum ada aktivitas tercatat" description="Perubahan yang dilakukan admin akan muncul di sini." /></td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($logs->hasPages())
                    <div class="border-t border-slate-100 p-5">{{ $logs->links() }}</div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
