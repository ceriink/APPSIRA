<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 leading-tight">
            {{ __('Catat Pembayaran Iuran Warga') }}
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

                <form action="{{ route('admin.dues.store') }}" method="POST" class="space-y-5">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Pilih Warga</label>
                        <select name="user_id" class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm bg-gray-50 focus:bg-white focus:ring-2 focus:ring-purple-500" required>
                            <option value="">-- Pilih Warga --</option>
                            @foreach($citizens as $citizen)
                                <option value="{{ $citizen->id }}">{{ $citizen->name }} (NIK: {{ $citizen->nik }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Bulan dan tahun tagihan</label>
                            <input type="month" name="month_year" value="{{ old('month_year', now()->format('Y-m')) }}" class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm" required>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Nominal (Rp)</label>
                        <input type="number" name="amount" value="20000" placeholder="Contoh: 20000" class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm bg-gray-50 focus:bg-white focus:ring-2 focus:ring-purple-500" required>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Tanggal Pembayaran</label>
                        <input type="date" name="payment_date" value="{{ date('Y-m-d') }}" class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm bg-gray-50 focus:bg-white focus:ring-2 focus:ring-purple-500" required>
                    </div>

                    <div class="flex items-center justify-end space-x-3 pt-4">
                        <a href="{{ route('admin.dues.index') }}" class="px-6 py-3 rounded-xl text-sm font-bold text-gray-600 bg-gray-100 hover:bg-gray-200 transition">Batal</a>
                        <button type="submit" class="px-6 py-3 rounded-xl text-sm font-bold text-white bg-purple-600 hover:bg-purple-700 shadow-md transition">Simpan Catatan Iuran</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>