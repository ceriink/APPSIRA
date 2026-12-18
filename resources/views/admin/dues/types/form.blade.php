<x-app-layout>
    <x-slot name="header"><h2 class="font-bold text-2xl text-gray-800">{{ $type ? 'Edit Jenis Tagihan' : 'Buat Jenis Tagihan' }}</h2></x-slot>
    <div class="py-8 bg-gray-50 min-h-screen">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ $type ? route('admin.dues.types.update', $type) : route('admin.dues.types.store') }}" class="bg-white rounded-2xl p-6 sm:p-8 shadow-sm space-y-5">
                @csrf
                @if ($type)@method('PUT')@endif
                @if ($errors->any())<div class="rounded-xl bg-rose-50 p-4 text-sm text-rose-800">{{ $errors->first() }}</div>@endif
                <div><label class="block text-sm font-bold mb-1">Nama jenis iuran</label><input name="name" value="{{ old('name', $type?->name) }}" maxlength="150" required class="w-full rounded-xl border-gray-300"></div>
                <div><label class="block text-sm font-bold mb-1">Keterangan</label><textarea name="description" rows="3" maxlength="2000" class="w-full rounded-xl border-gray-300">{{ old('description', $type?->description) }}</textarea></div>
                <div class="grid sm:grid-cols-2 gap-4">
                    <div><label class="block text-sm font-bold mb-1">Nominal (Rp)</label><input type="number" name="amount" min="1" max="1000000000" value="{{ old('amount', $type?->amount) }}" required class="w-full rounded-xl border-gray-300"></div>
                    <div>
                        <label class="block text-sm font-bold mb-1">Periode tagihan</label>
                        <select name="period" required class="w-full rounded-xl border-gray-300">
                            @foreach (['weekly' => 'Mingguan', 'monthly' => 'Bulanan', 'yearly' => 'Tahunan'] as $value => $label)
                                <option value="{{ $value }}" @selected(old('period', $type?->period ?? 'monthly') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div><label class="block text-sm font-bold mb-1">Tanggal jatuh tempo</label><input type="number" name="due_day" min="1" max="28" value="{{ old('due_day', $type?->due_day ?? 10) }}" required class="w-full rounded-xl border-gray-300"><p class="mt-1 text-xs text-gray-500">Mingguan: 1=Senin s.d. 7=Minggu; bulanan/tahunan: tanggal 1–28.</p></div>
                    <div><label class="block text-sm font-bold mb-1">Bulan jatuh tempo (tahunan)</label><select name="due_month" class="w-full rounded-xl border-gray-300"><option value="">Pilih bulan</option>@foreach (range(1, 12) as $month)<option value="{{ $month }}" @selected((int) old('due_month', $type?->due_month) === $month)>{{ \Carbon\Carbon::create()->month($month)->translatedFormat('F') }}</option>@endforeach</select></div>
                </div>
                <div>
                    <label class="block text-sm font-bold mb-1">Warga yang dikenakan</label>
                    <select name="target_scope" required class="w-full rounded-xl border-gray-300">
                        <option value="all" @selected(old('target_scope', $type?->target_scope ?? 'all') === 'all')>Semua warga</option>
                        <option value="selected" @selected(old('target_scope', $type?->target_scope) === 'selected')>Warga tertentu / kelompok pilihan</option>
                    </select>
                    <label class="block text-sm font-semibold mt-3 mb-1">Pilih warga (gunakan Ctrl/Command untuk memilih beberapa)</label>
                    <select name="recipients[]" multiple size="7" class="w-full rounded-xl border-gray-300">
                        @php $selectedUsers = old('recipients', $type?->users?->pluck('id')->all() ?? []); @endphp
                        @foreach ($citizens as $citizen)
                            <option value="{{ $citizen->id }}" @selected(in_array($citizen->id, $selectedUsers))>{{ $citizen->name }} ({{ $citizen->nik ?? 'NIK belum diisi' }})</option>
                        @endforeach
                    </select>
                </div>
                <label class="flex items-center gap-2 text-sm font-semibold"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $type?->is_active ?? true))> Aktifkan penerbitan berkala otomatis</label>
                <div class="flex justify-end gap-3"><a href="{{ route('admin.dues.types.index') }}" class="rounded-xl bg-gray-100 px-5 py-3 text-sm font-bold">Batal</a><button class="rounded-xl bg-purple-700 px-5 py-3 text-sm font-bold text-white">Simpan jenis</button></div>
            </form>
        </div>
    </div>
</x-app-layout>
