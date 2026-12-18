<?php

namespace App\Http\Controllers;

use App\Models\LetterRequest;
use App\Models\VillageOfficial;
use App\Models\VillageProfile;
use App\Notifications\CitizenUpdate;
use App\Services\NotificationDeliveryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AdminLetterController extends Controller
{
    // Tampilkan daftar pengajuan surat warga
    public function index()
    {
        $letters = LetterRequest::with('user')->latest()->paginate(20);

        return view('admin.letters.index', compact('letters'));
    }

    // Setujui atau Tolak Pengajuan Surat
    public function updateStatus(Request $request, $id, NotificationDeliveryService $notifications)
    {
        $letter = LetterRequest::findOrFail($id);

        $request->validate([
            'status' => ['required', Rule::in(['waiting', 'verified', 'ready_print', 'rejected'])],
            'official_number' => ['nullable', 'string', 'max:100', Rule::requiredIf($request->input('status') === 'ready_print')],
            'rejection_note' => ['nullable', 'string', 'max:2000', Rule::requiredIf($request->input('status') === 'rejected')],
        ]);

        $previousStatus = $letter->status;
        $letter->update([
            'status' => $request->status,
            'official_number' => $request->status === 'ready_print' ? $request->official_number : $letter->official_number,
            'rejection_note' => $request->status === 'rejected' ? $request->rejection_note : null,
            'verified_at' => $request->status === 'ready_print' ? ($letter->verified_at ?? now()) : $letter->verified_at,
        ]);

        if ($previousStatus !== $letter->status && $letter->user) {
            $statusLabels = [
                'waiting' => 'Menunggu verifikasi',
                'verified' => 'Diverifikasi',
                'ready_print' => 'Siap dicetak',
                'rejected' => 'Ditolak',
            ];
            $notice = new CitizenUpdate(
                'letter_status',
                'Status pengajuan surat berubah',
                'Pengajuan '.$letter->letter_type.' kini berstatus '.($statusLabels[$letter->status] ?? $letter->status).'.',
                route('warga.dashboard'),
            );
            $notifications->sendToUser($letter->user, $notice, 'letter_status', $notice->pushPayload());
        }

        $message = 'Status pengajuan surat berhasil diperbarui.';

        return redirect()->back()->with('success', $message);
    }

    // Halaman Cetak PDF / Print Surat Resmi
    public function printPdf($id)
    {
        $letter = LetterRequest::with('user')->findOrFail($id);

        if ($letter->status !== 'ready_print') {
            return redirect()->back()->with('error', 'Surat harus disetujui terlebih dahulu sebelum dicetak.');
        }

        return view('admin.letters.print', [
            'letter' => $letter,
            'profile' => VillageProfile::first(),
            'head' => VillageOfficial::where('position', 'like', '%kepala desa%')->orderBy('sort_order')->first(),
        ]);
    }

    public function printForCitizen(LetterRequest $letter)
    {
        abort_unless((int) $letter->user_id === Auth::id(), 403);
        abort_unless($letter->status === 'ready_print', 403, 'Surat belum siap dicetak.');
        $letter->load('user');

        return view('admin.letters.print', [
            'letter' => $letter,
            'profile' => VillageProfile::first(),
            'head' => VillageOfficial::where('position', 'like', '%kepala desa%')->orderBy('sort_order')->first(),
        ]);
    }

    public function downloadSupportingDocument(LetterRequest $letter)
    {
        abort_unless($letter->supporting_document_path, 404);
        abort_unless(Storage::disk('local')->exists($letter->supporting_document_path), 404);

        return Storage::disk('local')->download(
            $letter->supporting_document_path,
            basename($letter->supporting_document_path),
        );
    }
}
