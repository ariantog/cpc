<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EventStatus;
use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class EventStatusController extends Controller
{
    public function registration(Event $event): RedirectResponse
    {
        $event->update(['status' => EventStatus::Registration]);

        return back()->with('status', 'Registration is open.');
    }

    public function live(Event $event): RedirectResponse
    {
        DB::transaction(function () use ($event) {
            Event::query()
                ->where('status', EventStatus::Live)
                ->where('id', '!=', $event->id)
                ->update(['status' => EventStatus::Finished]);

            $event->update(['status' => EventStatus::Live]);
        });

        return back()->with('status', 'Event is live.');
    }

    public function finish(Event $event): RedirectResponse
    {
        $event->update(['status' => EventStatus::Finished]);

        return back()->with('status', 'Event finished.');
    }
}