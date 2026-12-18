<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 leading-tight">
            {{ __('Kirim Pengaduan / Laporan Warga') }}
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

                <form action="{{ route('warga.complaint.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Judul / Perihal Laporan</label>
                        <input type="text" name="title" placeholder="Contoh: Lampu Jalan Mati di RT 03" class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm bg-gray-50 focus:bg-white focus:ring-2 focus:ring-purple-500" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Kategori</label>
                        <select name="category" required class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm">
                            @foreach (['Infrastruktur', 'Kebersihan', 'Keamanan', 'Pelayanan', 'Lainnya'] as $category)
                                <option value="{{ $category }}" @selected(old('category') === $category)>{{ $category }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Deskripsi & Lokasi Kejadian</label>
                        <textarea name="description" rows="4" placeholder="Jelaskan detail permasalahan dan lokasi persisnya..." class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm bg-gray-50 focus:bg-white focus:ring-2 focus:ring-purple-500" required></textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Foto Bukti Lokasi (Opsional)</label>
                        <input type="file" name="photo" accept="image/jpeg,image/png,image/jpg" class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm bg-gray-50 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-green-100 file:text-green-700 hover:file:bg-green-200"> 
                        <p class="text-xs text-gray-400 mt-1">Format: JPG, PNG. Maksimal ukuran 2MB.</p>
                    </div>

                    <div class="flex items-center justify-end space-x-3 pt-4">
                        <a href="{{ route('warga.dashboard') }}" class="px-6 py-3 rounded-xl text-sm font-bold text-gray-600 bg-gray-100 hover:bg-gray-200 transition">Batal</a>
                        <button type="submit" class="px-6 py-3 rounded-xl text-sm font-bold text-white bg-[#047857] hover:bg-[#064E3B] shadow-md transition">Kirim Pengaduan</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>