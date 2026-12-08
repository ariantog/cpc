<?php

namespace App\Http\Controllers;

use App\Enums\EventStatus;
use App\Models\Event;
use App\Services\LeaderboardService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicLeaderboardController extends Controller
{
    public function home(Request $request, LeaderboardService $leaderboard): View
    {
        $event = $this->resolveEvent($request);

        return view('public.leaderboard', [
            'event' => $event,
            'rows' => $event ? $leaderboard->rowsForEvent($event) : collect(),
            'events' => Event::query()->orderByDesc('event_date')->orderByDesc('id')->get(),
            'pollSeconds' => config('race.leaderboard_poll_seconds'),
        ]);
    }

    public function show(Event $event, LeaderboardService $leaderboard): View
    {
        return view('public.leaderboard', [
            'event' => $event,
            'rows' => $leaderboard->rowsForEvent($event),
            'events' => Event::query()->orderByDesc('event_date')->orderByDesc('id')->get(),
            'pollSeconds' => config('race.leaderboard_poll_seconds'),
        ]);
    }

    public function json(Event $event, LeaderboardService $leaderboard): JsonResponse
    {
        return response()->json([
            'event' => [
                'id' => $event->id,
                'name' => $event->name,
                'status' => $event->status->value,
                'event_date' => $event->event_date->toDateString(),
            ],
            'rows' => $leaderboard->rowsForEvent($event),
            'generated_at' => now()->toIso8601String(),
        ]);
    }

    private function resolveEvent(Request $request): ?Event
    {
        if ($request->filled('event')) {
            return Event::query()->find($request->integer('event'));
        }

        return Event::query()
            ->where('status', EventStatus::Live)
            ->orderByDesc('id')
            ->first()
            ?? Event::query()->orderByDesc('event_date')->orderByDesc('id')->first();
    }
}