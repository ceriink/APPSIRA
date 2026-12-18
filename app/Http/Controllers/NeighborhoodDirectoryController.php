<?php

namespace App\Http\Controllers;

use App\Models\Neighborhood;
use App\Models\NeighborhoodEvent;
use App\Models\Resident;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class NeighborhoodDirectoryController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate(['search' => ['nullable', 'string', 'max:100']]);
        $viewer = $request->user();
        $resident = $viewer->resident_id
            ? Resident::select(['id', 'neighborhood_id', 'status'])->with('neighborhood:id,parent_id,type,name,address_label,leader_name,leader_contact,leader_contact_public,description')->find($viewer->resident_id)
            : null;
        $neighborhood = $resident?->status === 'aktif' ? $resident->neighborhood : null;
        $visibleMembers = null;

        if ($neighborhood) {
            $visibleMembers = Resident::query()
                ->select(['id', 'name', 'neighborhood_id', 'family_role'])
                ->where('neighborhood_id', $neighborhood->id)
                ->where('status', 'aktif')
                ->whereHas('user', fn ($query) => $query->where('role', 'warga')->where('directory_visible', true))
                ->with(['user' => fn ($query) => $query->select([
                    'id', 'resident_id', 'name', 'email', 'phone',
                    'directory_visible', 'directory_contact_visible',
                    'directory_photo_visible', 'directory_photo_path',
                ])])
                ->when($validated['search'] ?? null, fn ($query, $term) => $query->where('name', 'like', '%'.$term.'%'))
                ->orderBy('name')
                ->paginate(24)
                ->withQueryString();
        }

        $neighborhoods = Neighborhood::with('parent:id,name,type')
            ->orderBy('type')
            ->orderBy('name')
            ->get([
                'id', 'parent_id', 'type', 'name', 'address_label',
                'leader_name', 'leader_contact', 'leader_contact_public', 'description',
            ]);
        $scopeIds = array_filter([$neighborhood?->id, $neighborhood?->parent_id]);
        $events = NeighborhoodEvent::with('neighborhood:id,name,type')
            ->where('is_published', true)
            ->where(function ($query) use ($scopeIds): void {
                $query->whereNull('neighborhood_id');
                if ($scopeIds) {
                    $query->orWhereIn('neighborhood_id', $scopeIds);
                }
            })
            ->orderByRaw('starts_at IS NULL')
            ->orderBy('starts_at')
            ->get(['id', 'neighborhood_id', 'category', 'title', 'description', 'starts_at', 'location']);

        return view('warga.directory.index', compact('neighborhood', 'visibleMembers', 'neighborhoods', 'events'));
    }

    public function photo(Request $request, User $user)
    {
        abort_unless(User::forCurrentTenant()->whereKey($user->id)->exists(), 404);

        $isOwner = $user->is($request->user());
        abort_unless($user->directory_photo_path, 404);

        if (! $isOwner) {
            $viewerResident = $request->user()->resident;
            $profileResident = $user->resident;
            abort_unless(
                $user->role === 'warga'
                    && $user->directory_visible
                    && $user->directory_photo_visible
                    && $viewerResident?->status === 'aktif'
                    && $profileResident?->status === 'aktif'
                    && $viewerResident->neighborhood_id
                    && $viewerResident->neighborhood_id === $profileResident->neighborhood_id,
                404,
            );
        }

        abort_unless(Storage::disk('local')->exists($user->directory_photo_path), 404);

        return Storage::disk('local')->response($user->directory_photo_path);
    }
}
