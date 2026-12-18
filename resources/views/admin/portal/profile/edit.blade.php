<x-app-layout>
    <x-slot name="header"><h2 class="text-2xl font-black text-slate-800">Profil dan Identitas Desa</h2></x-slot>
    <div class="min-h-screen bg-slate-50 py-10">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            <form action="{{ route('admin.portal.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-7 rounded-3xl bg-white p-6 shadow-sm sm:p-9">
                @csrf
                @method('PUT')
                @if (session('success'))<p class="rounded-xl bg-emerald-50 p-4 text-sm font-semibold text-emerald-800">{{ session('success') }}</p>@endif
                @if ($errors->any())<div class="rounded-xl bg-rose-50 p-4 text-sm text-rose-800"><ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
                <div>
                    <h3 class="text-lg font-extrabold text-slate-900">Identitas</h3>
                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        @foreach (['village_name' => 'Nama desa', 'district' => 'Kecamatan', 'regency' => 'Kabupaten/Kota', 'province' => 'Provinsi', 'phone' => 'Telepon', 'email' => 'Email'] as $name => $label)
                            <label class="block text-sm font-semibold text-slate-700">{{ $label }}
                                <input name="{{ $name }}" value="{{ old($name, $profile->$name) }}" class="mt-1 w-full rounded-xl border-slate-300" @required($name === 'village_name')>
                                @error($name)<span class="mt-1 block text-xs text-rose-600">{{ $message }}</span>@enderror
                            </label>
                        @endforeach
                        <label class="block text-sm font-semibold text-slate-700 sm:col-span-2">Alamat kantor
                            <textarea name="address" rows="2" class="mt-1 w-full rounded-xl border-slate-300">{{ old('address', $profile->address) }}</textarea>
                        </label>
                    </div>
                </div>
                <div>
                    <h3 class="text-lg font-extrabold text-slate-900">Sambutan Kepala Desa</h3>
                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        <label class="block text-sm font-semibold text-slate-700">Nama kepala desa
                            <input name="head_name" value="{{ old('head_name', $profile->head_name) }}" class="mt-1 w-full rounded-xl border-slate-300">
                        </label>
                        <label class="block text-sm font-semibold text-slate-700 sm:col-span-2">Sambutan
                            <textarea name="head_message" rows="4" class="mt-1 w-full rounded-xl border-slate-300">{{ old('head_message', $profile->head_message) }}</textarea>
                        </label>
                    </div>
                </div>
                <div>
                    <h3 class="text-lg font-extrabold text-slate-900">Sejarah, Visi, dan Misi</h3>
                    <div class="mt-4 space-y-4">
                        <label class="block text-sm font-semibold text-slate-700">Sejarah singkat
                            <textarea name="history" rows="5" class="mt-1 w-full rounded-xl border-slate-300">{{ old('history', $profile->history) }}</textarea>
                        </label>
                        <label class="block text-sm font-semibold text-slate-700">Visi
                            <textarea name="vision" rows="3" class="mt-1 w-full rounded-xl border-slate-300">{{ old('vision', $profile->vision) }}</textarea>
                        </label>
                        <label class="block text-sm font-semibold text-slate-700">Misi
                            <textarea name="mission" rows="5" class="mt-1 w-full rounded-xl border-slate-300">{{ old('mission', $profile->mission) }}</textarea>
                        </label>
                    </div>
                </div>
                <div class="grid gap-5 sm:grid-cols-2">
                    <label class="block text-sm font-semibold text-slate-700">Logo desa (maks. 5 MB)
                        <input type="file" name="logo" accept="image/*" class="mt-2 block w-full text-sm">
                        @if ($profile->logo_path)<img src="{{ asset('storage/'.$profile->logo_path) }}" alt="Logo saat ini" class="mt-3 h-20 w-20 rounded-lg object-cover">@endif
                    </label>
                    <label class="block text-sm font-semibold text-slate-700">Bagan struktur organisasi (maks. 5 MB)
                        <input type="file" name="organization_chart" accept="image/*" class="mt-2 block w-full text-sm">
                        @if ($profile->organization_chart_path)<img src="{{ asset('storage/'.$profile->organization_chart_path) }}" alt="Bagan saat ini" class="mt-3 max-h-32 rounded-lg object-contain">@endif
                    </label>
                </div>
                <div class="flex justify-end gap-3">
                    <a href="{{ route('admin.portal.index') }}" class="rounded-xl bg-slate-100 px-5 py-3 font-bold text-slate-700">Kembali</a>
                    <button class="rounded-xl bg-emerald-700 px-6 py-3 font-bold text-white hover:bg-emerald-800">Simpan Profil</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
