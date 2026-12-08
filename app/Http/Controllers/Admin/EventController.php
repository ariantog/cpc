<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EventStatus;
use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventStation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(): View
    {
        $events = Event::query()->orderByDesc('event_date')->orderByDesc('id')->paginate(20);

        return view('admin.events.index', compact('events'));
    }

    public function create(): View
    {
        return view('admin.events.create', ['stationCount' => 8]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'event_date' => ['required', 'date'],
            'timezone' => ['nullable', 'string', 'max:64'],
            'station_count' => ['required', 'integer', 'min:1', 'max:32'],
            'station_names' => ['nullable', 'array'],
            'station_names.*' => ['nullable', 'string', 'max:255'],
            'reader_ids' => ['required', 'array'],
            'reader_ids.*' => ['required', 'string', 'max:64'],
        ]);

        $event = Event::query()->create([
            'name' => $validated['name'],
            'event_date' => $validated['event_date'],
            'timezone' => $validated['timezone'] ?? 'UTC',
            'status' => EventStatus::Draft,
        ]);

        $this->syncStations($event, (int) $validated['station_count'], $validated['reader_ids'], $validated['station_names'] ?? []);

        return redirect()->route('admin.events.show', $event)->with('status', 'Event created.');
    }

    public function show(Event $event): View
    {
        $event->load(['stations', 'participants' => fn ($q) => $q->orderBy('display_name')]);

        return view('admin.events.show', compact('event'));
    }

    public function edit(Event $event): View
    {
        $event->load('stations');

        return view('admin.events.edit', compact('event'));
    }

    public function update(Request $request, Event $event): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'event_date' => ['required', 'date'],
            'timezone' => ['nullable', 'string', 'max:64'],
            'station_count' => ['required', 'integer', 'min:1', 'max:32'],
            'station_names' => ['nullable', 'array'],
            'station_names.*' => ['nullable', 'string', 'max:255'],
            'reader_ids' => ['required', 'array'],
            'reader_ids.*' => ['required', 'string', 'max:64'],
        ]);

        $event->update([
            'name' => $validated['name'],
            'event_date' => $validated['event_date'],
            'timezone' => $validated['timezone'] ?? 'UTC',
        ]);

        $this->syncStations($event, (int) $validated['station_count'], $validated['reader_ids'], $validated['station_names'] ?? []);

        return redirect()->route('admin.events.show', $event)->with('status', 'Event updated.');
    }

    public function destroy(Event $event): RedirectResponse
    {
        if ($event->status === EventStatus::Live) {
            return back()->withErrors(['event' => 'Cannot delete a live event.']);
        }

        $event->delete();

        return redirect()->route('admin.events.index')->with('status', 'Event deleted.');
    }

    /**
     * @param  array<int, string|null>  $names
     * @param  array<int, string>  $readerIds
     */
    private function syncStations(Event $event, int $count, array $readerIds, array $names): void
    {
        $event->stations()->delete();

        for ($i = 1; $i <= $count; $i++) {
            EventStation::query()->create([
                'event_id' => $event->id,
                'sequence' => $i,
                'name' => ($names[$i] ?? null) ?: "Station {$i}",
                'reader_id' => (string) ($readerIds[$i] ?? $i),
            ]);
        }
    }
}