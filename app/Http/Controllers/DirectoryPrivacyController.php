<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class DirectoryPrivacyController extends Controller
{
    public function edit(Request $request): View
    {
        return view('warga.directory.privacy', ['user' => $request->user()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'phone' => ['nullable', 'string', 'max:40'],
            'directory_visible' => ['nullable', 'boolean'],
            'directory_contact_visible' => ['nullable', 'boolean'],
            'directory_photo_visible' => ['nullable', 'boolean'],
            'directory_photo' => ['nullable', 'image', 'max:2048'],
            'remove_photo' => [
                'nullable',
                'boolean',
                function (string $attribute, mixed $value, \Closure $fail) use ($request): void {
                    if ($request->boolean($attribute) && $request->hasFile('directory_photo')) {
                        $fail('Pilih hapus foto atau unggah foto baru, bukan keduanya.');
                    }
                },
            ],
        ]);
        $user = $request->user();
        $oldPhoto = $user->directory_photo_path;
        $newPhoto = $request->file('directory_photo')?->store('directory-photos', 'local');
        if ($request->hasFile('directory_photo') && ! $newPhoto) {
            throw ValidationException::withMessages(['directory_photo' => 'Foto profil gagal disimpan. Silakan coba kembali.']);
        }
        $directoryVisible = $request->boolean('directory_visible');
        $photoPath = $request->boolean('remove_photo') ? null : ($newPhoto ?? $oldPhoto);

        try {
            $user->update([
                'phone' => $validated['phone'] ?? null,
                'directory_visible' => $directoryVisible,
                'directory_contact_visible' => $directoryVisible && $request->boolean('directory_contact_visible'),
                'directory_photo_visible' => $directoryVisible
                    && $photoPath !== null
                    && $request->boolean('directory_photo_visible'),
                'directory_photo_path' => $photoPath,
            ]);
        } catch (\Throwable $exception) {
            if ($newPhoto) {
                Storage::disk('local')->delete($newPhoto);
            }
            throw $exception;
        }

        if (($newPhoto || $request->boolean('remove_photo')) && $oldPhoto) {
            Storage::disk('local')->delete($oldPhoto);
        }

        return back()->with('success', 'Pengaturan direktori dan privasi berhasil disimpan.');
    }
}
