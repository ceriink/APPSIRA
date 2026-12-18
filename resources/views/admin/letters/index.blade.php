<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 leading-tight">
            {{ __('Kelola Pengajuan Surat Pengantar Warga') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 p-4 rounded-2xl text-sm font-semibold">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-rose-50 border border-rose-200 text-rose-800 p-4 rounded-2xl text-sm font-semibold">
                    {{ session('error') }}
                </div>
            @endif
            @if ($errors->any())
                <div class="bg-rose-50 border border-rose-200 text-rose-800 p-4 rounded-2xl text-sm">{{ $errors->first() }}</div>
            @endif

            <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden">
                <div class="p-6 sm:p-8 border-b border-gray-100">
                    <h3 class="text-xl font-extrabold text-gray-900">Daftar Permohonan Surat</h3>
                    <p class="text-sm text-gray-500 mt-0.5">Verifikasi, setujui, atau cetak surat pengantar warga.</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-100">
                        <thead class="bg-gray-50/50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Pemohon</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Jenis Surat</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Keperluan</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Dokumen</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Status / Nomor surat</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Tindak lanjut</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @forelse($letters as $letter)
                            <tr class="hover:bg-gray-50/50 transition">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-bold text-gray-900">{{ $letter->user->name ?? 'Warga' }}</div>
                                    <div class="text-xs text-gray-500">NIK: {{ $letter->user->nik ?? '-' }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-800">{{ $letter->letter_type }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600 max-w-xs truncate">{{ $letter->purpose }}</td>
                                <td class="px-6 py-4">
                                    @if ($letter->supporting_document_path)
                                        <a href="{{ route('admin.letters.document', $letter) }}" class="text-xs font-bold text-purple-700 underline">Unduh dokumen</a>
                                    @else
                                        <span class="text-xs text-gray-400">—</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-gray-100 text-gray-800">{{ ['waiting' => 'Menunggu', 'verified' => 'Diverifikasi', 'ready_print' => 'Siap cetak', 'rejected' => 'Ditolak'][$letter->status] ?? $letter->status }}</span>
                                    @if($letter->official_number)<div class="mt-1 text-xs text-gray-500">{{ $letter->official_number }}</div>@endif
                                    @if($letter->rejection_note)<div class="mt-1 text-xs text-rose-700">{{ $letter->rejection_note }}</div>@endif
                                </td>
                                <td class="px-6 py-4">
                                    <form action="{{ route('admin.letters.update', $letter->id) }}" method="POST" class="min-w-52 space-y-2">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" class="w-full text-xs rounded-xl border-gray-300">
                                            @foreach (['waiting' => 'Menunggu', 'verified' => 'Diverifikasi', 'ready_print' => 'Siap cetak', 'rejected' => 'Ditolak'] as $value => $label)
                                                <option value="{{ $value }}" @selected($letter->status === $value)>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                        <input name="official_number" value="{{ $letter->official_number }}" placeholder="Nomor surat (wajib saat siap cetak)" class="w-full text-xs rounded-xl border-gray-300">
                                        <textarea name="rejection_note" rows="2" placeholder="Catatan penolakan" class="w-full text-xs rounded-xl border-gray-300">{{ $letter->rejection_note }}</textarea>
                                        <button class="bg-purple-700 text-white font-bold px-3 py-2 rounded-xl text-xs">Simpan status</button>
                                    </form>
                                    @if($letter->status == 'ready_print')
                                        <a href="{{ route('admin.letters.print', $letter->id) }}" target="_blank" class="inline-block bg-purple-50 hover:bg-purple-100 text-purple-700 font-bold px-4 py-1.5 rounded-xl text-xs transition">Cetak PDF</a>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-sm text-gray-400">Belum ada pengajuan surat dari warga.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="p-6">{{ $letters->links() }}</div>
            </div>

        </div>
    </div>
</x-app-layout>