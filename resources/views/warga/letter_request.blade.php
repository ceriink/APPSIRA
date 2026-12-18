<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h2 class="font-bold text-2xl text-gray-900 tracking-tight">Ajukan Surat Pengantar</h2>
                <p class="text-sm text-gray-500 mt-0.5">Lengkapi formulir di bawah untuk mengajukan permohonan surat ke pihak desa/kelurahan.</p>
            </div>
        </div>
    </x-slot>

    <div class="py-8 bg-gray-50/80 min-h-screen">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl border border-emerald-900/10 shadow-sm overflow-hidden">
                {{-- Header Aksen Emerald --}}
                <div class="px-6 py-5 bg-gradient-to-r from-[#064E3B] to-[#047857] text-white">
                    <h3 class="text-base font-bold">Formulir Permohonan Surat</h3>
                    <p class="text-xs text-emerald-100 mt-1">Pastikan jenis surat, keterangan tujuan, dan dokumen pendukung sudah sesuai sebelum dikirim.</p>
                </div>

                <form action="{{ route('warga.letter.store') }}" method="POST" enctype="multipart/form-data" class="p-6 sm:p-7 space-y-6">
                    @csrf

                    {{-- Jenis Surat --}}
                    <div>
                        <label for="letter_type" class="block text-sm font-bold text-gray-800 mb-2">
                            Jenis Surat <span class="text-rose-600">*</span>
                        </label>
                        <select id="letter_type" name="letter_type"
                            class="w-full rounded-xl border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-800 shadow-2xs transition focus:border-[#047857] focus:outline-none focus:ring-2 focus:ring-[#10B981]/25">
                            <option value="SKCK" {{ old('letter_type') === 'SKCK' ? 'selected' : '' }}>SKCK</option>
                            <option value="KTP" {{ old('letter_type') === 'KTP' ? 'selected' : '' }}>KTP</option>
                            <option value="Domisili" {{ old('letter_type') === 'Domisili' ? 'selected' : '' }}>Surat Keterangan Domisili</option>
                            <option value="Keterangan usaha" {{ old('letter_type') === 'Keterangan usaha' ? 'selected' : '' }}>Surat Keterangan Usaha</option>
                            <option value="Tidak mampu" {{ old('letter_type') === 'Tidak mampu' ? 'selected' : '' }}>Surat Keterangan Tidak Mampu</option>
                            <option value="Lainnya" {{ old('letter_type') === 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                        @error('letter_type')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Keterangan / Tujuan --}}
                    <div>
                        <label for="description" class="block text-sm font-bold text-gray-800 mb-2">
                            Keterangan / Tujuan <span class="text-rose-600">*</span>
                        </label>
                        <textarea id="description" name="description" rows="4"
                            placeholder="Tuliskan keperluan pengajuan surat secara jelas (contoh: untuk mengajukan KIP-K)..."
                            class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-800 placeholder:text-gray-400 shadow-2xs transition focus:border-[#047857] focus:outline-none focus:ring-2 focus:ring-[#10B981]/25">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Dokumen Pendukung --}}
                    <div>
                        <label for="supporting_document" class="block text-sm font-bold text-gray-800 mb-2">
                            Dokumen pendukung <span class="font-normal text-gray-500">(PDF/JPG/PNG, maks. 10 MB)</span>
                        </label>

                        <div class="rounded-xl border border-dashed border-emerald-700/30 bg-emerald-50/40 p-4 transition hover:bg-emerald-50/70">
                            <input id="supporting_document" name="supporting_document" type="file"
                                accept=".pdf,.jpg,.jpeg,.png"
                                class="block w-full text-sm text-gray-600
                                    file:mr-4 file:rounded-lg file:border-0
                                    file:bg-[#047857] file:px-4 file:py-2
                                    file:text-xs file:font-bold file:text-white
                                    hover:file:bg-[#064E3B] file:cursor-pointer file:transition">
                            <p class="mt-2.5 text-xs text-gray-600">
                                Dokumen disimpan secara privat dan hanya dapat diunduh oleh admin.
                            </p>
                        </div>
                        @error('supporting_document')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Aksi Tombol --}}
                    <div class="pt-2 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-3 border-t border-gray-100">
                        <a href="{{ route('warga.dashboard') }}"
                            class="inline-flex items-center justify-center rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50">
                            Batal
                        </a>
                        <button type="submit"
                            class="inline-flex items-center justify-center rounded-xl bg-[#047857] px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-[#064E3B] focus:outline-none focus:ring-2 focus:ring-[#10B981] focus:ring-offset-2 cursor-pointer">
                            Kirim Pengajuan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>