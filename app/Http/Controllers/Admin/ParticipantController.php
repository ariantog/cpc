<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Participant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ParticipantController extends Controller
{
    public function store(Request $request, Event $event): RedirectResponse
    {
        $validated = $request->validate([
            'display_name' => ['required', 'string', 'max:255'],
            'rfid_tag' => [
                'required',
                'string',
                'max:128',
                Rule::unique('participants', 'rfid_tag')->where(fn ($q) => $q->where('event_id', $event->id)),
            ],
        ]);

        $tag = Participant::normalizeRfidTag($validated['rfid_tag']);

        $event->participants()->create([
            'display_name' => $validated['display_name'],
            'rfid_tag' => $tag,
        ]);

        return back()->with('status', 'Participant registered.');
    }

    public function destroy(Event $event, Participant $participant): RedirectResponse
    {
        if ($participant->event_id !== $event->id) {
            abort(404);
        }

        $participant->delete();

        return back()->with('status', 'Participant removed.');
    }
}