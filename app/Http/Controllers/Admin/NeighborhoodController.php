<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Neighborhood;
use App\Models\NeighborhoodEvent;
use App\Models\User;
use App\Notifications\CitizenUpdate;
use App\Services\NotificationDeliveryService;
use App\Support\TenantContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class NeighborhoodController extends Controller
{
    public function index(): View
    {
        $neighborhoods = Neighborhood::with('parent')
            ->withCount(['residents', 'events'])
            ->orderBy('type')
            ->orderBy('name')
            ->get();
        $events = NeighborhoodEvent::with('neighborhood')->latest('starts_at')->latest()->paginate(15);

        return view('admin.neighborhoods.index', compact('neighborhoods', 'events'));
    }

    public function create(): View
    {
        $neighborhood = null;
        $rwUnits = Neighborhood::where('type', 'rw')->orderBy('name')->get();

        return view('admin.neighborhoods.form', compact('neighborhood', 'rwUnits'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedNeighborhood($request);
        Neighborhood::create($validated);

        return redirect()->route('admin.neighborhoods.index')->with('success', 'Informasi RT/RW berhasil ditambahkan.');
    }

    public function edit(Neighborhood $neighborhood): View
    {
        $rwUnits = Neighborhood::where('type', 'rw')->where('id', '!=', $neighborhood->id)->orderBy('name')->get();

        return view('admin.neighborhoods.form', compact('neighborhood', 'rwUnits'));
    }

    public function update(Request $request, Neighborhood $neighborhood): RedirectResponse
    {
        $validated = $this->validatedNeighborhood($request);
        if ($neighborhood->type === 'rw' && $validated['type'] !== 'rw' && $neighborhood->children()->exists()) {
            return back()->withErrors(['type' => 'Unit RW yang masih memiliki RT tidak dapat diubah menjadi jenis lain.'])->withInput();
        }

        $neighborhood->update($validated);

        return redirect()->route('admin.neighborhoods.index')->with('success', 'Informasi RT/RW berhasil diperbarui.');
    }

    public function createEvent(): View
    {
        $event = null;
        $neighborhoods = Neighborhood::orderBy('type')->orderBy('name')->get();

        return view('admin.neighborhoods.event-form', compact('event', 'neighborhoods'));
    }

    public function storeEvent(Request $request, NotificationDeliveryService $notifications): RedirectResponse
    {
        $validated = $this->validatedEvent($request);
        $event = NeighborhoodEvent::create($validated + ['created_by' => $request->user()->id]);
        if ($event->is_published) {
            $this->notifyPublishedEvent($event, $notifications);
        }

        return redirect()->route('admin.neighborhoods.index')->with('success', 'Informasi lingkungan berhasil ditambahkan.');
    }

    public function editEvent(NeighborhoodEvent $event): View
    {
        $neighborhoods = Neighborhood::orderBy('type')->orderBy('name')->get();

        return view('admin.neighborhoods.event-form', compact('event', 'neighborhoods'));
    }

    public function updateEvent(Request $request, NeighborhoodEvent $event, NotificationDeliveryService $notifications): RedirectResponse
    {
        $wasPublished = $event->is_published;
        $event->update($this->validatedEvent($request));
        if (! $wasPublished && $event->is_published) {
            $this->notifyPublishedEvent($event, $notifications);
        }

        return redirect()->route('admin.neighborhoods.index')->with('success', 'Informasi lingkungan berhasil diperbarui.');
    }

    public function destroyEvent(NeighborhoodEvent $event): RedirectResponse
    {
        $event->delete();

        return back()->with('success', 'Informasi lingkungan berhasil dihapus.');
    }

    private function validatedNeighborhood(Request $request): array
    {
        $type = $request->input('type');

        return $request->validate([
            'type' => ['required', Rule::in(['rt', 'rw', 'perumahan'])],
            'name' => ['required', 'string', 'max:120'],
            'parent_id' => [
                'nullable',
                $type === 'rt' ? 'required' : 'prohibited',
                Rule::exists('neighborhoods', 'id')->where(fn ($query) => $query
                    ->where('type', 'rw')
                    ->where('subscription_id', TenantContext::subscriptionId())),
            ],
            'address_label' => ['nullable', 'string', 'max:180'],
            'leader_name' => ['nullable', 'string', 'max:255'],
            'leader_contact' => ['nullable', 'string', 'max:100', 'required_if:leader_contact_public,1'],
            'leader_contact_public' => ['nullable', 'boolean'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);
    }

    private function validatedEvent(Request $request): array
    {
        return $request->validate([
            'neighborhood_id' => [
                'nullable',
                Rule::exists('neighborhoods', 'id')->where('subscription_id', TenantContext::subscriptionId()),
            ],
            'category' => ['required', Rule::in(['activity', 'work_schedule', 'security', 'cleanliness', 'facility'])],
            'title' => ['required', 'string', 'max:180'],
            'description' => ['required', 'string', 'max:3000'],
            'starts_at' => ['nullable', 'date'],
            'location' => ['nullable', 'string', 'max:180'],
            'is_published' => ['nullable', 'boolean'],
        ]) + ['is_published' => $request->boolean('is_published')];
    }

    private function notifyPublishedEvent(NeighborhoodEvent $event, NotificationDeliveryService $notifications): void
    {
        $event->loadMissing('neighborhood');
        $unit = $event->neighborhood;
        $recipientQuery = User::forCurrentTenant();
        $category = $unit ? 'neighborhood_info' : 'village_event';

        if ($unit) {
            $neighborhoodIds = [$unit->id];
            if ($unit->type === 'rw') {
                $neighborhoodIds = array_merge($neighborhoodIds, $unit->children()->pluck('id')->all());
            }
            $recipientQuery->whereHas('resident', fn ($query) => $query
                ->where('status', 'aktif')
                ->whereIn('neighborhood_id', $neighborhoodIds));
        }

        $notice = new CitizenUpdate(
            $category,
            $event->title,
            $event->description,
            route('warga.directory.index'),
        );
        $notifications->sendToUsers($recipientQuery, $notice, $category, $notice->pushPayload());
    }
}
