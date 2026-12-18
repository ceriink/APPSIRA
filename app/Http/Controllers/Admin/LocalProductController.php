<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LocalProduct;
use App\Support\PortalImage;
use App\Support\PortalSlug;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class LocalProductController extends Controller
{
    public function index(): View
    {
        $products = LocalProduct::latest()->paginate(20);

        return view('admin.portal.products.index', compact('products'));
    }

    public function create(): View
    {
        return view('admin.portal.products.form', ['product' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProduct($request);
        $validated['slug'] = PortalSlug::unique($validated['name'], LocalProduct::class);
        $validated['image_path'] = PortalImage::store($request->file('image'));
        $validated['is_published'] = $request->boolean('is_published');
        unset($validated['image']);
        LocalProduct::create($validated);

        return redirect()->route('admin.products.index')->with('success', 'Produk UMKM berhasil disimpan.');
    }

    public function edit(LocalProduct $product): View
    {
        return view('admin.portal.products.form', compact('product'));
    }

    public function update(Request $request, LocalProduct $product): RedirectResponse
    {
        $validated = $this->validateProduct($request);
        $oldImage = $product->image_path;
        $validated['slug'] = PortalSlug::unique($validated['name'], LocalProduct::class, $product->id);
        $validated['image_path'] = PortalImage::store($request->file('image')) ?? $oldImage;
        $validated['is_published'] = $request->boolean('is_published');
        unset($validated['image']);
        $product->update($validated);
        PortalImage::deleteReplaced($oldImage, $product->image_path);

        return redirect()->route('admin.products.index')->with('success', 'Produk UMKM berhasil diperbarui.');
    }

    public function destroy(LocalProduct $product): RedirectResponse
    {
        if ($product->image_path) {
            Storage::disk('public')->delete($product->image_path);
        }

        $product->delete();

        return back()->with('success', 'Produk UMKM berhasil dihapus.');
    }

    private function validateProduct(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'business_name' => ['required', 'string', 'max:255'],
            'owner_name' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:120'],
            'price' => ['nullable', 'numeric', 'min:0', 'max:9999999999.99'],
            'contact' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:10000'],
            'image' => ['nullable', 'image', 'max:5120'],
        ]);
    }
}
