<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 leading-tight">
            {{ __('Lapor Pengaduan Warga') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-8 rounded-3xl shadow-xl border border-gray-100 relative">
                <div class="absolute top-0 left-8 right-8 h-1.5 bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-700 rounded-t-full"></div>

                <div class="mb-6 mt-2">
                    <h3 class="text-xl font-extrabold text-gray-900">Formulir Pengaduan Lingkungan</h3>
                    <p class="text-sm text-gray-500 mt-1">Sampaikan keluhan atau masalah fasilitas umum agar segera ditindaklanjuti pengurus RT.</p>
                </div>

                <form action="{{ route('warga.complaint.store') }}" method="POST" class="space-y-6">
                    @csrf
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Judul / Topik Pengaduan</label>
                        <input type="text" name="title" class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 text-sm transition bg-gray-50 focus:bg-white" placeholder="Contoh: Lampu Penerangan Jalan Padam di RT 03" required>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Detail / Keterangan Lengkap</label>
                        <textarea name="description" rows="5" class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 text-sm transition bg-gray-50 focus:bg-white" placeholder="Jelaskan kronologi atau lokasi spesifik masalah secara detail..." required></textarea>
                    </div>

                    <div>
                        <button type="submit" class="w-full bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-700 hover:opacity-95 text-white font-bold py-3.5 px-4 rounded-xl shadow-lg transition duration-200 text-sm">
                            Kirim Pengaduan Sekarang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>