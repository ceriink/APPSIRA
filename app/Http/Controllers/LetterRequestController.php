<?php

namespace App\Http\Controllers;

use App\Models\LetterRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class LetterRequestController extends Controller
{
    // Menampilkan halaman form pengajuan
    public function create()
    {
        return view('warga.letter_request');
    }

    // Menyimpan data pengajuan
    public function store(Request $request)
    {
        $validated = $request->validate([
            'letter_type' => ['required', Rule::in(['SKCK', 'KTP', 'Domisili', 'Keterangan usaha', 'Tidak mampu', 'Lainnya'])],
            'description' => ['required', 'string', 'max:5000'],
            'supporting_document' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
        ]);
        $documentPath = $request->file('supporting_document')?->store('letter-requests', 'local');
        if ($request->hasFile('supporting_document') && ! $documentPath) {
            throw new \RuntimeException('Dokumen pendukung gagal disimpan.');
        }

        LetterRequest::create([
            'user_id' => Auth::id(),
            'letter_type' => $validated['letter_type'],
            'purpose' => $validated['description'],
            'status' => 'waiting',
            'supporting_document_path' => $documentPath,
        ]);

        return redirect()->route('warga.dashboard')->with('success', 'Pengajuan berhasil dikirim!');
    }
}
