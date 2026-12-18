<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 leading-tight">
            {{ __('Edit Data Warga') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-3xl shadow-xl border border-gray-100 p-8">
                
                @if ($errors->any())
                    <div class="mb-6 bg-rose-50 border border-rose-200 text-rose-800 p-4 rounded-2xl text-sm">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.citizens.update', $citizen->id) }}" method="POST" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name', $citizen->name) }}" class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm bg-gray-50 focus:bg-white focus:ring-2 focus:ring-purple-500" required>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Email</label>
                        <input type="email" name="email" value="{{ old('email', $citizen->email) }}" class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm bg-gray-50 focus:bg-white focus:ring-2 focus:ring-purple-500" required>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">NIK (Nomor Induk Kependudukan)</label>
                        <input type="text" name="nik" value="{{ old('nik', $citizen->nik) }}" class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm bg-gray-50 focus:bg-white focus:ring-2 focus:ring-purple-500" required>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Nomor Telepon / WhatsApp</label>
                        <input type="text" name="phone" value="{{ old('phone', $citizen->phone) }}" class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm bg-gray-50 focus:bg-white focus:ring-2 focus:ring-purple-500" required>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Alamat Domisili</label>
                        <textarea name="address" rows="3" class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm bg-gray-50 focus:bg-white focus:ring-2 focus:ring-purple-500" required>{{ old('address', $citizen->address) }}</textarea>
                    </div>

                    <div>
                        <label for="role" class="block text-xs font-bold text-gray-500 uppercase mb-1">Hak Akses</label>
                        <select id="role" name="role" class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm bg-gray-50 focus:bg-white focus:ring-2 focus:ring-purple-500" required>
                            <option value="warga" @selected(old('role', $citizen->role) === 'warga')>Warga</option>
                            <option value="admin" @selected(old('role', $citizen->role) === 'admin')>Admin</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Password Baru (Opsional)</label>
                        <input type="password" name="password" placeholder="Kosongkan jika tidak ingin mengubah password" class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm bg-gray-50 focus:bg-white focus:ring-2 focus:ring-purple-500">
                    </div>

                    <div class="flex items-center justify-end space-x-3 pt-4">
                        <a href="{{ route('admin.citizens.index') }}" class="px-6 py-3 rounded-xl text-sm font-bold text-gray-600 bg-gray-100 hover:bg-gray-200 transition">Batal</a>
                        <button type="submit" class="px-6 py-3 rounded-xl text-sm font-bold text-white bg-purple-600 hover:bg-purple-700 shadow-md transition">Perbarui Data</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>