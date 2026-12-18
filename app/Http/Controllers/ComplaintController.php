<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Notifications\CitizenUpdate;
use App\Services\NotificationDeliveryService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ComplaintController extends Controller
{
    // Tampilan Warga: Form Buat Pengaduan
    public function create()
    {
        return view('warga.complaint.create');
    }

    // Simpan Pengaduan Warga
    public function store(Request $request)
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', Rule::in(['Infrastruktur', 'Kebersihan', 'Keamanan', 'Pelayanan', 'Lainnya'])],
            'description' => ['required', 'string', 'max:5000'],
            'photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:2048'],
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            // Simpan foto ke folder public/storage/complaints
            $photoPath = $request->file('photo')->store('complaints', 'public');
        }

        Complaint::create([
            'user_id' => auth()->id(),
            'title' => $request->title,
            'category' => $request->category,
            'description' => $request->description,
            'photo' => $photoPath,
            'status' => 'diterima',
        ]);

        return redirect()->route('warga.dashboard')->with('success', 'Laporan pengaduan berhasil dikirim ke pengurus RT!');
    }
    // 👇 TAMBAHKAN KODE INI UNTUK ADMIN

    // Tampilan Admin: Daftar Seluruh Pengaduan Warga
    public function indexAdmin(Request $request)
    {
        $filters = $request->validate([
            'category' => ['nullable', Rule::in(['Infrastruktur', 'Kebersihan', 'Keamanan', 'Pelayanan', 'Lainnya', 'Umum'])],
            'status' => ['nullable', Rule::in(['diterima', 'diproses', 'selesai', 'ditolak'])],
        ]);
        $query = Complaint::with(['user', 'followUps.admin'])->latest();
        $query->when($filters['category'] ?? null, fn ($builder, $category) => $builder->where('category', $category));
        $query->when($filters['status'] ?? null, fn ($builder, $status) => $builder->where('status', $status));
        $complaints = $query->paginate(20)->withQueryString();

        return view('admin.complaints.index', compact('complaints'));
    }

    // Update Status Pengaduan (Diproses / Selesai)
    public function updateStatus(Request $request, $id, NotificationDeliveryService $notifications)
    {
        $complaint = Complaint::findOrFail($id);

        $validated = $request->validate([
            'status' => ['required', Rule::in(['diterima', 'diproses', 'selesai', 'ditolak'])],
            'admin_reply' => ['nullable', 'string', 'max:5000'],
        ]);

        $previousReply = $complaint->admin_reply;
        $complaint->update([
            'status' => $validated['status'],
            'admin_reply' => $validated['admin_reply'] ?? null,
        ]);
        $complaint->followUps()->create([
            'admin_id' => auth()->id(),
            'status' => $validated['status'],
            'reply' => $validated['admin_reply'] ?? null,
        ]);

        if (filled($validated['admin_reply'] ?? null) && $previousReply !== $complaint->admin_reply) {
            $notice = new CitizenUpdate(
                'complaint_reply',
                'Balasan baru untuk aspirasi Anda',
                $complaint->admin_reply,
                route('warga.dashboard'),
            );
            $notifications->sendToUser($complaint->user, $notice, 'complaint_reply', $notice->pushPayload());
        }

        return redirect()->back()->with('success', 'Status pengaduan berhasil diperbarui!');
    }
}
