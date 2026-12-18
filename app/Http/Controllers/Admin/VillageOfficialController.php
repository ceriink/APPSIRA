<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VillageOfficial;
use App\Support\PortalImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class VillageOfficialController extends Controller
{
    public function index(): View
    {
        $officials = VillageOfficial::orderBy('sort_order')->orderBy('name')->paginate(20);

        return view('admin.portal.officials.index', compact('officials'));
    }

    public function create(): View
    {
        return view('admin.portal.officials.form', ['official' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateOfficial($request);
        $validated['photo_path'] = PortalImage::store($request->file('photo'));
        unset($validated['photo']);

        VillageOfficial::create($validated);

        return redirect()->route('admin.officials.index')->with('success', 'Perangkat desa berhasil ditambahkan.');
    }

    public function edit(VillageOfficial $official): View
    {
        return view('admin.portal.officials.form', compact('official'));
    }

    public function update(Request $request, VillageOfficial $official): RedirectResponse
    {
        $validated = $this->validateOfficial($request);
        $oldPhoto = $official->photo_path;
        $validated['photo_path'] = PortalImage::store($request->file('photo')) ?? $oldPhoto;
        unset($validated['photo']);
        $official->update($validated);
        PortalImage::deleteReplaced($oldPhoto, $official->photo_path);

        return redirect()->route('admin.officials.index')->with('success', 'Perangkat desa berhasil diperbarui.');
    }

    public function destroy(VillageOfficial $official): RedirectResponse
    {
        if ($official->photo_path) {
            Storage::disk('public')->delete($official->photo_path);
        }

        $official->delete();

        return back()->with('success', 'Perangkat desa berhasil dihapus.');
    }

    private function validateOfficial(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'position' => ['required', 'string', 'max:255'],
            'bio' => ['nullable', 'string', 'max:3000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:10000'],
            'photo' => ['nullable', 'image', 'max:5120'],
        ]);
    }
}
