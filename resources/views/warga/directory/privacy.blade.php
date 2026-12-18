<x-app-layout>
    <x-slot name="header"><h2 class="font-bold text-2xl text-gray-800">Privasi Direktori Warga</h2></x-slot>
    <div class="min-h-screen bg-gray-50 py-8">
        <div class="mx-auto max-w-3xl space-y-5 px-4 sm:px-6 lg:px-8">
            @if (session('success'))<div class="rounded-xl bg-emerald-50 p-4 text-sm text-emerald-800">{{ session('success') }}</div>@endif
            <form method="POST" action="{{ route('warga.directory.privacy.update') }}" enctype="multipart/form-data" class="space-y-5 rounded-2xl bg-white p-6 shadow-sm sm:p-8">
                @csrf @method('PUT')
                @if ($errors->any())<div class="rounded-xl bg-rose-50 p-4 text-sm text-rose-800">{{ $errors->first() }}</div>@endif
                <div><h3 class="font-extrabold">Profil Anda</h3><p class="mt-1 text-sm text-gray-500">{{ $user->name }} · {{ $user->email }}</p><p class="mt-2 text-xs text-gray-500">NIK, nomor KK, alamat lengkap, dan data keluarga tidak pernah ditampilkan di direktori.</p></div>
                <div><label class="mb-1 block text-sm font-bold">Nomor telepon</label><input name="phone" value="{{ old('phone', $user->phone) }}" maxlength="40" class="w-full rounded-xl border-gray-300"><p class="mt-1 text-xs text-gray-500">Nomor hanya terlihat oleh warga lain jika Anda mengaktifkan persetujuan kontak.</p></div>
                <div><label class="mb-1 block text-sm font-bold">Foto profil (opsional)</label><input type="file" name="directory_photo" accept="image/*" class="block w-full text-sm"><p class="mt-1 text-xs text-gray-500">JPG, PNG, atau format gambar lain, maksimal 2 MB. Foto tersimpan privat.</p>
                    @if ($user->directory_photo_path)<div class="mt-3 flex items-center gap-3"><img src="{{ route('warga.directory.photo', $user) }}" alt="Foto profil Anda" class="h-16 w-16 rounded-full object-cover"><label class="flex items-center gap-2 text-xs"><input type="checkbox" name="remove_photo" value="1"> Hapus foto</label></div>@endif
                </div>
                <section class="space-y-4 rounded-xl border border-emerald-100 bg-emerald-50 p-4">
                    <label class="flex items-start gap-3 text-sm font-bold text-emerald-950"><input type="checkbox" name="directory_visible" value="1" @checked(old('directory_visible', $user->directory_visible)) class="mt-1"> Saya bersedia nama saya muncul di direktori warga satu lingkungan.</label>
                    <label class="flex items-start gap-3 text-sm text-emerald-950"><input type="checkbox" name="directory_contact_visible" value="1" @checked(old('directory_contact_visible', $user->directory_contact_visible)) class="mt-1"> Saya menyetujui nomor telepon dan email ditampilkan kepada warga satu lingkungan.</label>
                    <label class="flex items-start gap-3 text-sm text-emerald-950"><input type="checkbox" name="directory_photo_visible" value="1" @checked(old('directory_photo_visible', $user->directory_photo_visible)) class="mt-1"> Saya menyetujui foto profil ditampilkan kepada warga satu lingkungan.</label>
                    <p class="text-xs leading-5 text-emerald-900">Nama dan foto hanya dapat dilihat warga yang masuk dan terdaftar di lingkungan yang sama. Kontak dan foto bersifat opsional dan dapat Anda nonaktifkan kapan saja.</p>
                </section>
                <div class="flex flex-wrap justify-between gap-3"><a href="{{ route('warga.directory.index') }}" class="rounded-xl bg-gray-100 px-5 py-3 text-sm font-bold">Kembali ke direktori</a><button class="rounded-xl bg-[#047857] px-5 py-3 text-sm font-bold text-white">Simpan pengaturan privasi</button></div>
            </form>
        </div>
    </div>
</x-app-layout>
