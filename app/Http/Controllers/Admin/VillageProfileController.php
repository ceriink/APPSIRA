<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VillageProfile;
use App\Support\PortalImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VillageProfileController extends Controller
{
    public function edit(): View
    {
        $profile = VillageProfile::query()->first() ?? VillageProfile::create([]);

        return view('admin.portal.profile.edit', compact('profile'));
    }

    public function update(Request $request): RedirectResponse
    {
        $profile = VillageProfile::query()->first() ?? VillageProfile::create([]);
        $validated = $request->validate([
            'village_name' => ['required', 'string', 'max:255'],
            'district' => ['nullable', 'string', 'max:255'],
            'regency' => ['nullable', 'string', 'max:255'],
            'province' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:2000'],
            'phone' => ['nullable', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:255'],
            'head_name' => ['nullable', 'string', 'max:255'],
            'head_message' => ['nullable', 'string', 'max:10000'],
            'history' => ['nullable', 'string', 'max:30000'],
            'vision' => ['nullable', 'string', 'max:5000'],
            'mission' => ['nullable', 'string', 'max:10000'],
            'logo' => ['nullable', 'image', 'max:5120'],
            'organization_chart' => ['nullable', 'image', 'max:5120'],
        ]);

        $oldLogo = $profile->logo_path;
        $oldChart = $profile->organization_chart_path;
        $validated['logo_path'] = PortalImage::store($request->file('logo')) ?? $oldLogo;
        $validated['organization_chart_path'] = PortalImage::store($request->file('organization_chart')) ?? $oldChart;
        unset($validated['logo'], $validated['organization_chart']);
        $profile->update($validated);

        PortalImage::deleteReplaced($oldLogo, $profile->logo_path);
        PortalImage::deleteReplaced($oldChart, $profile->organization_chart_path);

        return back()->with('success', 'Profil desa berhasil diperbarui.');
    }
}
