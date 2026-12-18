<x-app-layout>
    <x-slot name="header"><h2 class="font-bold text-2xl text-gray-800">{{ $neighborhood ? 'Edit Lingkungan' : 'Tambah RT/RW atau Perumahan' }}</h2></x-slot>
    <div class="min-h-screen bg-gray-50 py-8">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ $neighborhood ? route('admin.neighborhoods.update', $neighborhood) : route('admin.neighborhoods.store') }}" class="space-y-5 rounded-2xl bg-white p-6 shadow-sm sm:p-8">
                @csrf
                @if ($neighborhood)@method('PUT')@endif
                @if ($errors->any())<div class="rounded-xl bg-rose-50 p-4 text-sm text-rose-800">{{ $errors->first() }}</div>@endif
                <div><label class="mb-1 block text-sm font-bold">Jenis unit</label><select name="type" required class="w-full rounded-xl border-gray-300"><option value="rw" @selected(old('type', $neighborhood?->type) === 'rw')>RW</option><option value="rt" @selected(old('type', $neighborhood?->type) === 'rt')>RT</option><option value="perumahan" @selected(old('type', $neighborhood?->type) === 'perumahan')>Perumahan / lingkungan</option></select></div>
                <div><label class="mb-1 block text-sm font-bold">Nama atau nomor unit</label><input name="name" value="{{ old('name', $neighborhood?->name) }}" maxlength="120" placeholder="Contoh: 01 atau Melati Indah" required class="w-full rounded-xl border-gray-300"></div>
                <div><label class="mb-1 block text-sm font-bold">RW induk (khusus unit RT)</label><select name="parent_id" class="w-full rounded-xl border-gray-300"><option value="">Pilih RW</option>@foreach ($rwUnits as $rw)<option value="{{ $rw->id }}" @selected((string) old('parent_id', $neighborhood?->parent_id) === (string) $rw->id)>{{ $rw->name }}</option>@endforeach</select></div>
                <div><label class="mb-1 block text-sm font-bold">Label alamat lingkungan</label><input name="address_label" value="{{ old('address_label', $neighborhood?->address_label) }}" maxlength="180" placeholder="Contoh: RT 01 / RW 03, kawasan sisi utara" class="w-full rounded-xl border-gray-300"><p class="mt-1 text-xs text-gray-500">Gunakan keterangan umum wilayah, bukan alamat rumah warga.</p></div>
                <div class="grid gap-4 sm:grid-cols-2"><div><label class="mb-1 block text-sm font-bold">Nama ketua</label><input name="leader_name" value="{{ old('leader_name', $neighborhood?->leader_name) }}" maxlength="255" class="w-full rounded-xl border-gray-300"></div><div><label class="mb-1 block text-sm font-bold">Kontak ketua</label><input name="leader_contact" value="{{ old('leader_contact', $neighborhood?->leader_contact) }}" maxlength="100" class="w-full rounded-xl border-gray-300"></div></div>
                <label class="flex items-start gap-2 text-sm"><input type="checkbox" name="leader_contact_public" value="1" @checked(old('leader_contact_public', $neighborhood?->leader_contact_public)) class="mt-1"> Ketua telah menyetujui kontak ini ditampilkan kepada warga</label>
                <div><label class="mb-1 block text-sm font-bold">Informasi wilayah</label><textarea name="description" rows="3" maxlength="2000" class="w-full rounded-xl border-gray-300">{{ old('description', $neighborhood?->description) }}</textarea></div>
                <div class="flex justify-end gap-3"><a href="{{ route('admin.neighborhoods.index') }}" class="rounded-xl bg-gray-100 px-5 py-3 text-sm font-bold">Batal</a><button class="rounded-xl bg-[#047857] px-5 py-3 text-sm font-bold text-white">Simpan</button></div>
            </form>
        </div>
    </div>
</x-app-layout>
