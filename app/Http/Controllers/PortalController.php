<?php

namespace App\Http\Controllers;

use App\Models\LocalAttraction;
use App\Models\LocalProduct;
use App\Models\PortalPost;
use App\Models\VillageOfficial;
use App\Models\VillageProfile;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortalController extends Controller
{
    public function index(): View
    {
        $profile = $this->profile();
        $officials = VillageOfficial::orderBy('sort_order')->orderBy('name')->get();
        $posts = PortalPost::where('is_published', true)->latest('published_at')->take(4)->get();
        $products = LocalProduct::where('is_published', true)->latest()->take(4)->get();
        $attractions = LocalAttraction::where('is_published', true)->latest()->take(3)->get();

        return view('portal.home', compact('profile', 'officials', 'posts', 'products', 'attractions'));
    }

    public function posts(Request $request): View
    {
        $profile = $this->profile();
        $category = $request->validate([
            'category' => ['nullable', 'in:berita,pengumuman'],
        ])['category'] ?? null;
        $posts = PortalPost::where('is_published', true)
            ->when($category, fn ($query) => $query->where('category', $category))
            ->latest('published_at')
            ->paginate(9);

        return view('portal.posts.index', compact('profile', 'posts', 'category'));
    }

    public function post(string $slug): View
    {
        $post = PortalPost::where('is_published', true)->where('slug', $slug)->firstOrFail();
        $profile = $this->profile();

        return view('portal.posts.show', compact('profile', 'post'));
    }

    public function products(): View
    {
        $profile = $this->profile();
        $products = LocalProduct::where('is_published', true)->latest()->paginate(9);

        return view('portal.products.index', compact('profile', 'products'));
    }

    public function product(string $slug): View
    {
        $product = LocalProduct::where('is_published', true)->where('slug', $slug)->firstOrFail();
        $profile = $this->profile();

        return view('portal.products.show', compact('profile', 'product'));
    }

    public function attractions(): View
    {
        $profile = $this->profile();
        $attractions = LocalAttraction::where('is_published', true)->latest()->paginate(9);

        return view('portal.attractions.index', compact('profile', 'attractions'));
    }

    public function attraction(string $slug): View
    {
        $attraction = LocalAttraction::where('is_published', true)->where('slug', $slug)->firstOrFail();
        $profile = $this->profile();

        return view('portal.attractions.show', compact('profile', 'attraction'));
    }

    private function profile(): VillageProfile
    {
        return VillageProfile::query()->first() ?? new VillageProfile([
            'village_name' => 'Nama Desa',
            'head_name' => 'Kepala Desa',
        ]);
    }
}
