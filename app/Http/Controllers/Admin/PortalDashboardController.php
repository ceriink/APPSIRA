<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LocalAttraction;
use App\Models\LocalProduct;
use App\Models\PortalPost;
use App\Models\VillageOfficial;
use Illuminate\View\View;

class PortalDashboardController extends Controller
{
    public function index(): View
    {
        $counts = [
            'posts' => PortalPost::count(),
            'drafts' => PortalPost::where('is_published', false)->count(),
            'officials' => VillageOfficial::count(),
            'products' => LocalProduct::count(),
            'attractions' => LocalAttraction::count(),
        ];

        return view('admin.portal.index', compact('counts'));
    }
}
