<x-app-layout>
    <x-slot name="header"><h2 class="font-bold text-2xl text-gray-800">Dashboard Warga</h2></x-slot>
    <div class="py-8 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))<div class="rounded-2xl bg-emerald-50 p-4 text-sm font-semibold text-emerald-800">{{ session('success') }}</div>@endif

            <section class="rounded-3xl bg-gradient-to-r from-[#064E3B] to-[#047857] p-7 text-white shadow-lg">
                <p class="text-sm text-emerald-100">Selamat datang kembali</p>
                <h3 class="mt-1 text-3xl font-black">{{ $user->name }}</h3>
                <p class="mt-2 text-sm text-emerald-100">Informasi layanan, status permohonan, dan transparansi kas desa dalam satu tempat.</p>
            </section>

            <div class="grid lg:grid-cols-3 gap-5">
                <section class="lg:col-span-2 bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                    <h3 class="font-extrabold text-lg">Profil dan data keluarga</h3>
                    <dl class="mt-4 grid sm:grid-cols-2 gap-4 text-sm">
                        <div><dt class="text-gray-500">Nama</dt><dd class="font-semibold">{{ $user->name }}</dd></div>
                        <div><dt class="text-gray-500">Email</dt><dd class="font-semibold">{{ $user->email }}</dd></div>
                        <div><dt class="text-gray-500">NIK</dt><dd class="font-semibold">{{ $user->resident?->nik ?? $user->nik ?? 'Belum tertaut' }}</dd></div>
                        <div><dt class="text-gray-500">Telepon</dt><dd class="font-semibold">{{ $user->phone ?: '—' }}</dd></div>
                        <div><dt class="text-gray-500">Tempat/Tanggal lahir</dt><dd class="font-semibold">{{ $user->resident?->birth_place ?: '—' }} / {{ $user->resident?->birth_date?->format('d-m-Y') ?: '—' }}</dd></div>
                        <div><dt class="text-gray-500">Pekerjaan</dt><dd class="font-semibold">{{ $user->resident?->occupation ?: '—' }}</dd></div>
                        <div class="sm:col-span-2"><dt class="text-gray-500">Alamat</dt><dd class="font-semibold">{{ $user->resident?->family?->address ?? $user->address ?? '—' }}</dd></div>
                        @if ($user->resident?->family)
                            <div><dt class="text-gray-500">Nomor KK</dt><dd class="font-semibold">{{ $user->resident->family->kk_number }}</dd></div>
                            <div><dt class="text-gray-500">Status dalam keluarga</dt><dd class="font-semibold">{{ $user->resident->family_role ?: '—' }}</dd></div>
                        @endif
                    </dl>
                    @if ($user->resident?->family)
                        <div class="mt-5 border-t border-gray-100 pt-4">
                            <h4 class="text-sm font-bold">Anggota keluarga</h4>
                            <ul class="mt-2 grid sm:grid-cols-2 gap-2 text-sm">
                                @foreach ($user->resident->family->residents as $member)
                                    <li class="rounded-xl bg-gray-50 px-3 py-2">
                                        <span class="font-semibold">{{ $member->name }}</span>
                                        <span class="text-gray-500">· {{ $member->family_role ?: 'Anggota keluarga' }} · {{ ucfirst($member->status) }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @else
                        <p class="mt-4 rounded-xl bg-amber-50 p-3 text-sm text-amber-800">Akun belum tertaut ke registri penduduk. Hubungi admin untuk melengkapi data keluarga.</p>
                    @endif
                </section>

                <section class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                    <div class="flex items-center justify-between gap-2">
                        <h3 class="font-extrabold text-lg">Iuran {{ $currentYear }}</h3>
                        <a href="{{ route('warga.dues.index') }}" class="text-xs font-bold text-[#047857] hover:text-[#064E3B]">Lihat semua</a>
                    </div>
                    <div class="mt-4 space-y-3">
                        <p class="text-sm text-gray-500">Terbayar <strong class="text-emerald-700">Rp {{ number_format($finance['duesPaid'], 0, ',', '.') }}</strong></p>
                        <p class="text-sm text-gray-500">Tagihan belum lunas <strong class="text-amber-700">Rp {{ number_format($finance['duesOutstanding'], 0, ',', '.') }}</strong></p>
                        @forelse ($dues->take(4) as $due)
                            <div class="flex justify-between gap-3 border-t border-gray-100 pt-3 text-sm">
                                <span>{{ \Carbon\Carbon::createFromFormat('Y-m', $due->month_year)->translatedFormat('F') }}</span>
                                <span class="{{ $due->status === 'paid' ? 'text-emerald-700' : 'text-amber-700' }} font-bold">{{ $due->status === 'paid' ? 'Lunas' : 'Belum bayar' }}</span>
                            </div>
                        @empty
                            <p class="border-t border-gray-100 pt-3 text-sm text-gray-500">Belum ada tagihan yang diterbitkan.</p>
                        @endforelse
                    </div>
                </section>
            </div>

            <div class="grid lg:grid-cols-2 gap-5">
                <section class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                    <div class="p-5 border-b border-gray-100 flex justify-between items-center">
                        <h3 class="font-extrabold text-lg">Status pengajuan surat</h3>
                        <a href="{{ route('warga.letter.create') }}" class="rounded-xl bg-[#047857] hover:bg-[#064E3B] px-3 py-2 text-xs font-bold text-white transition">Ajukan surat</a>
                    </div>
                    <div class="divide-y divide-gray-100">
                        @forelse ($letters as $letter)
                            <article class="p-4 flex flex-wrap items-center justify-between gap-3">
                                <div>
                                    <h4 class="font-bold">{{ $letter->letter_type }}</h4>
                                    <p class="text-xs text-gray-500">{{ $letter->purpose }}</p>
                                    <p class="mt-1 text-xs font-bold text-[#064E3B]">{{ ['waiting' => 'Menunggu', 'verified' => 'Diverifikasi', 'ready_print' => 'Siap cetak', 'rejected' => 'Ditolak'][$letter->status] ?? $letter->status }}</p>
                                    @if ($letter->official_number)<p class="text-xs text-gray-500">Nomor: {{ $letter->official_number }}</p>@endif
                                    @if ($letter->rejection_note)<p class="mt-1 text-sm text-rose-700">Catatan admin: {{ $letter->rejection_note }}</p>@endif
                                </div>
                                @if ($letter->status === 'ready_print')
                                    <a href="{{ route('warga.letters.print', $letter) }}" target="_blank" rel="noopener" class="rounded-xl bg-emerald-700 hover:bg-[#064E3B] px-3 py-2 text-xs font-bold text-white transition">Cetak surat</a>
                                @endif
                            </article>
                        @empty
                            <p class="p-5 text-sm text-gray-500">Belum ada pengajuan surat.</p>
                        @endforelse
                    </div>
                </section>

                <section class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                    <div class="p-5 border-b border-gray-100 flex justify-between items-center">
                        <h3 class="font-extrabold text-lg">Pengumuman terbaru</h3>
                        <a href="{{ route('portal.posts.index') }}" class="text-xs font-bold text-[#047857] hover:text-[#064E3B]">Semua berita</a>
                    </div>
                    <div class="divide-y divide-gray-100">
                        @forelse ($announcements as $announcement)
                            <a href="{{ route('portal.posts.show', $announcement->slug) }}" class="block p-4 hover:bg-emerald-50/40 transition">
                                <div class="flex justify-between gap-3"><h4 class="font-bold">{{ $announcement->title }}</h4><span class="text-xs font-semibold capitalize text-[#047857]">{{ $announcement->category }}</span></div>
                                <p class="mt-1 text-sm text-gray-600">{{ $announcement->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($announcement->body), 100) }}</p>
                                <time class="mt-2 block text-xs text-gray-400">{{ $announcement->published_at->translatedFormat('d F Y') }}</time>
                            </a>
                        @empty
                            <p class="p-5 text-sm text-gray-500">Belum ada pengumuman terbaru.</p>
                        @endforelse
                    </div>
                </section>
            </div>

            <section class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="p-5 border-b border-gray-100 flex justify-between items-center">
                    <h3 class="font-extrabold text-lg">Notifikasi terbaru</h3>
                    <a href="{{ route('portal.notifications.index') }}" class="text-xs font-bold text-[#047857] hover:text-[#064E3B]">Semua notifikasi</a>
                </div>
                <div class="divide-y divide-gray-100">
                    @forelse ($notifications as $notification)
                        <a href="{{ $notification->data['url'] ?? route('portal.notifications.index') }}" class="flex items-start gap-3 p-4 hover:bg-emerald-50/40 transition">
                            <span class="mt-1 h-2.5 w-2.5 rounded-full {{ $notification->read_at ? 'bg-gray-300' : 'bg-[#10B981]' }}"></span>
                            <span class="min-w-0 flex-1"><strong class="block text-sm">{{ $notification->data['title'] ?? 'Notifikasi baru' }}</strong><span class="block text-xs text-gray-500">{{ $notification->data['excerpt'] ?? '' }}</span><time class="mt-1 block text-xs text-gray-400">{{ $notification->created_at->diffForHumans() }}</time></span>
                        </a>
                    @empty
                        <p class="p-5 text-sm text-gray-500">Belum ada notifikasi.</p>
                    @endforelse
                </div>
            </section>

            <section class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 sm:p-6">
                <div class="flex flex-wrap justify-between items-center gap-3">
                    <div><h3 class="font-extrabold text-lg">Transparansi keuangan publik</h3><p class="text-xs text-gray-500">Hanya transaksi yang telah ditandai untuk publikasi oleh admin.</p></div>
                    <a href="{{ route('warga.finance') }}" class="text-sm font-bold text-[#047857] hover:text-[#064E3B]">Rekap dan riwayat lengkap →</a>
                </div>
                <div class="mt-4 grid sm:grid-cols-3 gap-3">
                    <div class="rounded-xl bg-emerald-50 p-4"><p class="text-xs text-emerald-800">Pemasukan publik</p><p class="mt-1 font-black text-emerald-900">Rp {{ number_format($finance['income'], 0, ',', '.') }}</p></div>
                    <div class="rounded-xl bg-rose-50 p-4"><p class="text-xs text-rose-800">Pengeluaran publik</p><p class="mt-1 font-black text-rose-900">Rp {{ number_format($finance['expense'], 0, ',', '.') }}</p></div>
                    <div class="rounded-xl bg-emerald-100/70 p-4"><p class="text-xs text-[#064E3B]">Saldo transaksi publik</p><p class="mt-1 font-black text-[#064E3B]">Rp {{ number_format($finance['balance'], 0, ',', '.') }}</p></div>
                </div>
                @php $chartMax = max(1, $publicCashByMonth->max(fn ($month) => max($month['income'], $month['expense']))); @endphp
                <div class="mt-5 grid grid-cols-3 sm:grid-cols-6 gap-3 items-end">
                    @foreach ($publicCashByMonth as $month)
                        <div class="text-center">
                            <div class="h-24 flex items-end justify-center gap-1 border-b border-gray-100">
                                <div title="Pemasukan" class="w-4 rounded-t bg-emerald-500" style="height: {{ $month['income'] ? max(3, (int) ($month['income'] / $chartMax * 100)) : 0 }}%"></div>
                                <div title="Pengeluaran" class="w-4 rounded-t bg-rose-400" style="height: {{ $month['expense'] ? max(3, (int) ($month['expense'] / $chartMax * 100)) : 0 }}%"></div>
                            </div>
                            <p class="mt-1 text-xs text-gray-500">{{ $month['label'] }}</p>
                        </div>
                    @endforeach
                </div>
                <div class="mt-4 divide-y divide-gray-100">
                    @forelse ($publicTransactions as $transaction)
                        <div class="flex flex-wrap justify-between gap-2 py-3 text-sm">
                            <div><strong>{{ $transaction->category }}</strong><p class="text-xs text-gray-500">{{ $transaction->public_note }}</p></div>
                            <div class="text-right"><span class="font-bold {{ $transaction->type === 'income' ? 'text-emerald-700' : 'text-rose-700' }}">{{ $transaction->type === 'income' ? '+' : '−' }} Rp {{ number_format($transaction->amount, 0, ',', '.') }}</span><time class="block text-xs text-gray-400">{{ $transaction->transacted_on->format('d-m-Y') }}</time></div>
                        </div>
                    @empty
                        <p class="py-4 text-sm text-gray-500">Belum ada transaksi yang dipublikasikan.</p>
                    @endforelse
                </div>
            </section>

            <a href="{{ route('neighborhood-finance.public') }}" class="block rounded-2xl border border-emerald-200 bg-emerald-50 p-5 transition hover:bg-emerald-100">
                <h3 class="font-extrabold text-emerald-950">Laporan kas RT/RW / Perumahan →</h3>
                <p class="mt-1 text-sm text-emerald-800">Lihat, unduh, cetak, atau bagikan laporan keuangan lingkungan yang dipublikasikan.</p>
            </a>

            <a href="{{ route('warga.directory.index') }}" class="block rounded-2xl border border-emerald-100 bg-emerald-50/60 p-5 transition hover:bg-emerald-100/80">
                <h3 class="font-extrabold text-[#064E3B]">Direktori tetangga dan informasi RT/RW →</h3>
                <p class="mt-1 text-sm text-[#047857]">Kenali warga satu lingkungan, lihat pengurus, kegiatan, jadwal kerja bakti, keamanan, dan fasilitas umum.</p>
            </a>

            <section class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="p-5 border-b border-gray-100 flex justify-between items-center">
                    <h3 class="font-extrabold text-lg">Aspirasi dan pengaduan saya</h3>
                    <a href="{{ route('warga.complaint.create') }}" class="rounded-xl bg-rose-600 hover:bg-rose-700 px-3 py-2 text-xs font-bold text-white transition">Buat laporan</a>
                </div>
                <div class="divide-y divide-gray-100">
                    @forelse ($complaints as $complaint)
                        <article class="p-4">
                            <div class="flex flex-wrap justify-between gap-2"><h4 class="font-bold">{{ $complaint->title }}</h4><span class="text-xs font-bold text-[#047857]">{{ ucfirst($complaint->status) }}</span></div>
                            <p class="text-xs text-gray-500">{{ $complaint->category }} · {{ $complaint->created_at->format('d-m-Y') }}</p>
                            @if ($complaint->admin_reply)<p class="mt-2 text-sm text-gray-700"><strong>Balasan admin:</strong> {{ $complaint->admin_reply }}</p>@endif
                            @if ($complaint->followUps->isNotEmpty())
                                <details class="mt-2 text-xs text-gray-600"><summary class="cursor-pointer font-bold text-[#047857]">Riwayat tindak lanjut ({{ $complaint->followUps->count() }})</summary>@foreach ($complaint->followUps as $followUp)<p class="mt-2">{{ $followUp->created_at->format('d-m-Y H:i') }} · {{ ucfirst($followUp->status) }} · {{ $followUp->reply ?: 'Tidak ada catatan.' }}</p>@endforeach</details>
                            @endif
                        </article>
                    @empty
                        <p class="p-5 text-sm text-gray-500">Belum ada pengaduan atau aspirasi.</p>
                    @endforelse
                </div>
            </section>

            <div class="grid sm:grid-cols-2 gap-4">
                <a href="{{ route('warga.letter.create') }}" class="rounded-2xl bg-[#047857] hover:bg-[#064E3B] p-5 text-white font-bold transition">Ajukan surat online →</a>
                <a href="{{ route('warga.dues.index') }}" class="rounded-2xl bg-white hover:bg-emerald-50/50 p-5 border border-emerald-100 font-bold text-[#064E3B] transition">Lihat semua tagihan iuran →</a>
            </div>
        </div>
    </div>
</x-app-layout>