<?php

namespace App\Http\Controllers;

use App\Models\Family;
use App\Models\Neighborhood;
use App\Models\Resident;
use App\Models\ResidentStatusHistory;
use App\Models\Subscription;
use App\Models\User;
use App\Support\TenantContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ResidentRegistryController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:aktif,pindah,meninggal'],
            'sort' => ['nullable', 'in:name,nik,created_at'],
            'direction' => ['nullable', 'in:asc,desc'],
        ]);
        $query = Resident::with(['family', 'user', 'neighborhood']);

        if ($validated['search'] ?? false) {
            $term = $validated['search'];
            $query->where(function ($builder) use ($term): void {
                $builder->where('name', 'like', "%{$term}%")
                    ->orWhere('nik', 'like', "%{$term}%")
                    ->orWhereHas('family', fn ($family) => $family->where('kk_number', 'like', "%{$term}%"));
            });
        }

        if ($validated['status'] ?? false) {
            $query->where('status', $validated['status']);
        }

        $residents = $query
            ->orderBy($validated['sort'] ?? 'name', $validated['direction'] ?? 'asc')
            ->paginate(20)
            ->withQueryString();

        return view('admin.residents.index', compact('residents'));
    }

    public function show(Resident $resident): View
    {
        $resident->load(['family.residents.user', 'user', 'statusHistories.admin', 'neighborhood.parent']);

        return view('admin.residents.show', compact('resident'));
    }

    public function create(): View
    {
        $subscription = request()->user()->subscription;
        $this->ensureRegisteredTerritoryNeighborhood($subscription);
        $territoryType = $subscription?->territory_type;
        $neighborhoodTypes = $this->neighborhoodTypesFor($territoryType);
        $neighborhoods = Neighborhood::with('parent')
            ->when($neighborhoodTypes !== null, fn ($query) => $query->whereIn('type', $neighborhoodTypes))
            ->orderBy('type')
            ->orderBy('name')
            ->get();
        $neighborhoodLabel = $this->neighborhoodLabel($territoryType);

        return view('admin.residents.create', compact('neighborhoods', 'territoryType', 'neighborhoodLabel'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->mergeIfMissing(['status' => 'aktif']);
        $subscription = $request->user()->subscription;
        $this->ensureRegisteredTerritoryNeighborhood($subscription);
        $neighborhoodTypes = $this->neighborhoodTypesFor($subscription?->territory_type);
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nik' => ['required', 'digits:16', 'unique:residents,nik'],
            'kk_number' => ['required', 'digits:16', 'unique:families,kk_number'],
            'address' => ['required', 'string', 'max:2000'],
            'neighborhood_id' => [
                'nullable',
                Rule::exists('neighborhoods', 'id')->where(function ($query) use ($neighborhoodTypes): void {
                    $query->where('subscription_id', TenantContext::subscriptionId());
                    if ($neighborhoodTypes !== null) {
                        $query->whereIn('type', $neighborhoodTypes);
                    }
                }),
            ],
            'birth_place' => ['nullable', 'string', 'max:120'],
            'birth_date' => ['nullable', 'date'],
            'occupation' => ['nullable', 'string', 'max:120'],
            'family_role' => ['nullable', 'string', 'max:80'],
            'status' => ['required', 'in:aktif,pindah,meninggal'],
        ]);

        DB::transaction(function () use ($validated): void {
            $family = Family::updateOrCreate(
                ['kk_number' => $validated['kk_number']],
                ['address' => $validated['address']],
            );

            $account = User::forCurrentTenant()->where('nik', $validated['nik'])->lockForUpdate()->first();

            if ($account?->resident_id) {
                throw ValidationException::withMessages([
                    'nik' => 'Akun tersebut sudah terhubung ke data penduduk lain.',
                ]);
            }

            $resident = $family->residents()->create([
                'neighborhood_id' => $validated['neighborhood_id'] ?? null,
                'nik' => $validated['nik'],
                'name' => $validated['name'],
                'birth_place' => $validated['birth_place'] ?? null,
                'birth_date' => $validated['birth_date'] ?? null,
                'occupation' => $validated['occupation'] ?? null,
                'family_role' => $validated['family_role'] ?? null,
                'status' => $validated['status'],
                'status_changed_at' => $validated['status'] === 'aktif' ? null : now(),
            ]);

            $account?->update([
                'resident_id' => $resident->id,
                'name' => $resident->name,
                'address' => $family->address,
            ]);
        });

        return redirect()->route('admin.residents.index')->with('success', 'Data penduduk berhasil ditambahkan.');
    }

    public function edit(Resident $resident): View
    {
        $resident->load(['family', 'user']);
        $subscription = request()->user()->subscription;
        $this->ensureRegisteredTerritoryNeighborhood($subscription);
        $territoryType = $subscription?->territory_type;
        $neighborhoodTypes = $this->neighborhoodTypesFor($territoryType);
        $neighborhoods = Neighborhood::with('parent')
            ->when($neighborhoodTypes !== null, fn ($query) => $query->whereIn('type', $neighborhoodTypes))
            ->orderBy('type')
            ->orderBy('name')
            ->get();
        $neighborhoodLabel = $this->neighborhoodLabel($territoryType);

        return view('admin.residents.edit', compact('resident', 'neighborhoods', 'territoryType', 'neighborhoodLabel'));
    }

    public function update(Request $request, Resident $resident): RedirectResponse
    {
        $request->mergeIfMissing(['status' => $resident->status]);
        $subscription = $request->user()->subscription;
        $this->ensureRegisteredTerritoryNeighborhood($subscription);
        $neighborhoodTypes = $this->neighborhoodTypesFor($subscription?->territory_type);
        $resident->load('user');
        $nikRules = ['required', 'digits:16', 'unique:residents,nik,'.$resident->id];
        $nikRules[] = $resident->user ? 'unique:users,nik,'.$resident->user->id : 'unique:users,nik';

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nik' => $nikRules,
            'kk_number' => ['required', 'digits:16', Rule::unique('families', 'kk_number')->ignore($resident->family_id)],
            'address' => ['required', 'string', 'max:2000'],
            'neighborhood_id' => [
                'nullable',
                Rule::exists('neighborhoods', 'id')->where(function ($query) use ($neighborhoodTypes): void {
                    $query->where('subscription_id', TenantContext::subscriptionId());
                    if ($neighborhoodTypes !== null) {
                        $query->whereIn('type', $neighborhoodTypes);
                    }
                }),
            ],
            'birth_place' => ['nullable', 'string', 'max:120'],
            'birth_date' => ['nullable', 'date'],
            'occupation' => ['nullable', 'string', 'max:120'],
            'family_role' => ['nullable', 'string', 'max:80'],
            'status' => ['required', 'in:aktif,pindah,meninggal'],
        ]);

        DB::transaction(function () use ($validated, $resident): void {
            $family = Family::updateOrCreate(
                ['kk_number' => $validated['kk_number']],
                ['address' => $validated['address']],
            );

            $previousStatus = $resident->status;
            $statusChanged = $previousStatus !== $validated['status'];
            $resident->update([
                'family_id' => $family->id,
                'neighborhood_id' => $validated['neighborhood_id'] ?? null,
                'nik' => $validated['nik'],
                'name' => $validated['name'],
                'birth_place' => $validated['birth_place'] ?? null,
                'birth_date' => $validated['birth_date'] ?? null,
                'occupation' => $validated['occupation'] ?? null,
                'family_role' => $validated['family_role'] ?? null,
                'status' => $validated['status'],
                'status_changed_at' => $resident->status !== $validated['status']
                    ? now()
                    : $resident->status_changed_at,
            ]);

            $resident->user?->update([
                'nik' => $validated['nik'],
                'name' => $validated['name'],
                'address' => $family->address,
            ]);

            if ($statusChanged) {
                ResidentStatusHistory::create([
                    'resident_id' => $resident->id,
                    'admin_id' => auth()->id(),
                    'from_status' => $previousStatus,
                    'to_status' => $validated['status'],
                    'changed_at' => now(),
                ]);
            }
        });

        return redirect()->route('admin.residents.index')->with('success', 'Data penduduk berhasil diperbarui.');
    }

    public function destroy(Resident $resident): RedirectResponse
    {
        $family = $resident->family;
        DB::transaction(function () use ($resident, $family): void {
            $resident->delete();
            if ($family->residents()->doesntExist()) {
                $family->delete();
            }
        });

        return redirect()->route('admin.residents.index')->with('success', 'Data penduduk berhasil dihapus.');
    }

    private function neighborhoodTypesFor(?string $territoryType): ?array
    {
        return match ($territoryType) {
            'RT' => ['rt'],
            'RW' => ['rw'],
            'Perumahan' => ['perumahan'],
            'Desa/Kelurahan' => ['rt', 'rw', 'perumahan'],
            default => null,
        };
    }

    private function ensureRegisteredTerritoryNeighborhood(?Subscription $subscription): void
    {
        $type = match ($subscription?->territory_type) {
            'RT' => 'rt',
            'RW' => 'rw',
            'Perumahan' => 'perumahan',
            default => null,
        };

        if ($type !== null) {
            Neighborhood::firstOrCreate([
                'type' => $type,
                'name' => $subscription->territory_name,
            ]);
        }
    }

    private function neighborhoodLabel(?string $territoryType): string
    {
        return match ($territoryType) {
            'RT' => 'Lingkungan RT',
            'RW' => 'Lingkungan RW',
            'Perumahan' => 'Lingkungan Perumahan',
            default => 'Lingkungan RT/RW / Perumahan',
        };
    }
}
