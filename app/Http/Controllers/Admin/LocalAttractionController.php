<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LocalAttraction;
use App\Support\PortalImage;
use App\Support\PortalSlug;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class LocalAttractionController extends Controller
{
    public function index(): View
    {
        $attractions = LocalAttraction::latest()->paginate(20);

        return view('admin.portal.attractions.index', compact('attractions'));
    }

    public function create(): View
    {
        return view('admin.portal.attractions.form', ['attraction' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateAttraction($request);
        $validated['slug'] = PortalSlug::unique($validated['name'], LocalAttraction::class);
        $validated['image_path'] = PortalImage::store($request->file('image'));
        $validated['is_published'] = $request->boolean('is_published');
        unset($validated['image']);
        LocalAttraction::create($validated);

        return redirect()->route('admin.attractions.index')->with('success', 'Potensi desa berhasil disimpan.');
    }

    public function edit(LocalAttraction $attraction): View
    {
        return view('admin.portal.attractions.form', compact('attraction'));
    }

    public function update(Request $request, LocalAttraction $attraction): RedirectResponse
    {
        $validated = $this->validateAttraction($request);
        $oldImage = $attraction->image_path;
        $validated['slug'] = PortalSlug::unique($validated['name'], LocalAttraction::class, $attraction->id);
        $validated['image_path'] = PortalImage::store($request->file('image')) ?? $oldImage;
        $validated['is_published'] = $request->boolean('is_published');
        unset($validated['image']);
        $attraction->update($validated);
        PortalImage::deleteReplaced($oldImage, $attraction->image_path);

        return redirect()->route('admin.attractions.index')->with('success', 'Potensi desa berhasil diperbarui.');
    }

    public function destroy(LocalAttraction $attraction): RedirectResponse
    {
        if ($attraction->image_path) {
            Storage::disk('public')->delete($attraction->image_path);
        }

        $attraction->delete();

        return back()->with('success', 'Potensi desa berhasil dihapus.');
    }

    private function validateAttraction(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:120'],
            'location' => ['nullable', 'string', 'max:255'],
            'contact' => ['nullable', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:10000'],
            'image' => ['nullable', 'image', 'max:5120'],
        ]);
    }
}
