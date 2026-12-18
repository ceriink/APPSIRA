<form action="{{ $action }}" method="POST" class="space-y-5">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif
    @if ($errors->any())
        <div class="bg-rose-50 border border-rose-200 text-rose-800 p-4 rounded-2xl text-sm">
            <ul class="list-disc list-inside">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif
    <div>
        <label for="name" class="block text-xs font-bold text-gray-500 uppercase mb-1">Nama sesuai identitas</label>
        <input id="name" name="name" value="{{ old('name', $resident?->name) }}" maxlength="255" required class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm">
    </div>
    <div>
        <label for="nik" class="block text-xs font-bold text-gray-500 uppercase mb-1">NIK (16 digit)</label>
        <input id="nik" name="nik" value="{{ old('nik', $resident?->nik) }}" inputmode="numeric" minlength="16" maxlength="16" required class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm">
    </div>
    <div>
        <label for="kk_number" class="block text-xs font-bold text-gray-500 uppercase mb-1">Nomor KK (16 digit)</label>
        <input id="kk_number" name="kk_number" value="{{ old('kk_number', $resident?->family?->kk_number) }}" inputmode="numeric" minlength="16" maxlength="16" required class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm">
    </div>
    <div>
        <label for="address" class="block text-xs font-bold text-gray-500 uppercase mb-1">Alamat Keluarga</label>
        <textarea id="address" name="address" rows="3" maxlength="2000" required class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm">{{ old('address', $resident?->family?->address) }}</textarea>
    </div>
    <div>
        <label for="neighborhood_id" class="block text-xs font-bold text-gray-500 uppercase mb-1">{{ $neighborhoodLabel }}</label>
        @if ($territoryType)
            <p class="mb-1 text-xs text-gray-500">Pilihan disesuaikan dengan jenis wilayah pendaftaran: {{ $territoryType }}.</p>
        @endif
        <select id="neighborhood_id" name="neighborhood_id" class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm">
            <option value="">Belum ditentukan</option>
            @foreach ($neighborhoods as $neighborhood)
                <option value="{{ $neighborhood->id }}" @selected((string) old('neighborhood_id', $resident?->neighborhood_id) === (string) $neighborhood->id)>
                    {{ ['rt' => 'RT', 'rw' => 'RW', 'perumahan' => 'Perumahan'][$neighborhood->type] ?? $neighborhood->type }} {{ $neighborhood->name }}{{ $neighborhood->parent ? ' · RW '.$neighborhood->parent->name : '' }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="grid md:grid-cols-2 gap-4">
        <div>
            <label for="birth_place" class="block text-xs font-bold text-gray-500 uppercase mb-1">Tempat lahir</label>
            <input id="birth_place" name="birth_place" value="{{ old('birth_place', $resident?->birth_place) }}" maxlength="120" class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm">
        </div>
        <div>
            <label for="birth_date" class="block text-xs font-bold text-gray-500 uppercase mb-1">Tanggal lahir</label>
            <input id="birth_date" type="date" name="birth_date" value="{{ old('birth_date', $resident?->birth_date?->format('Y-m-d')) }}" class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm">
        </div>
        <div>
            <label for="occupation" class="block text-xs font-bold text-gray-500 uppercase mb-1">Pekerjaan</label>
            <input id="occupation" name="occupation" value="{{ old('occupation', $resident?->occupation) }}" maxlength="120" class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm">
        </div>
        <div>
            <label for="family_role" class="block text-xs font-bold text-gray-500 uppercase mb-1">Status dalam keluarga</label>
            <input id="family_role" name="family_role" value="{{ old('family_role', $resident?->family_role) }}" maxlength="80" placeholder="Kepala keluarga, istri, anak..." class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm">
        </div>
        <div>
            <label for="status" class="block text-xs font-bold text-gray-500 uppercase mb-1">Status kependudukan</label>
            <select id="status" name="status" required class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm">
                @foreach (['aktif' => 'Aktif', 'pindah' => 'Pindah', 'meninggal' => 'Meninggal'] as $value => $label)
                    <option value="{{ $value }}" @selected(old('status', $resident?->status ?? 'aktif') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="flex justify-end gap-3 pt-4">
        <a href="{{ route('admin.residents.index') }}" class="px-6 py-3 rounded-xl text-sm font-bold text-gray-600 bg-gray-100">Batal</a>
        <button type="submit" class="px-6 py-3 rounded-xl text-sm font-bold text-white bg-purple-600">Simpan</button>
    </div>
</form>
