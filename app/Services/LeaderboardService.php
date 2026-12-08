<?php

namespace App\Services;

use App\Models\Event;
use App\Models\Participant;
use Illuminate\Support\Collection;

class LeaderboardService
{
    /**
     * @return Collection<int, array<string, mixed>>
     */
    public function rowsForEvent(Event $event): Collection
    {
        $totalStations = (int) $event->stations()->count();

        $participants = $event->participants()
            ->with(['stationTimes' => fn ($q) => $q->orderBy('station_sequence')])
            ->get();

        return $participants
            ->map(fn (Participant $p) => $this->row($p, $totalStations))
            ->sortBy(fn (array $row) => $row['_sort'])
            ->values()
            ->map(fn (array $row) => collect($row)->except('_sort')->all());
    }

    /**
     * @return array<string, mixed>
     */
    private function row(Participant $p, int $totalStations): array
    {
        $stationLabel = $this->stationLabel($p, $totalStations);
        $elapsedSeconds = $this->elapsedSeconds($p);

        $lastOutSequence = (int) $p->stationTimes
            ->filter(fn ($st) => $st->time_out !== null)
            ->max('station_sequence') ?? 0;

        return [
            'id' => $p->id,
            'name' => $p->display_name,
            'station_label' => $stationLabel,
            'time_label' => $this->formatDuration($elapsedSeconds),
            'finished' => $p->finished_at !== null,
            'dnf' => $p->dnf,
            '_sort' => [
                $p->finished_at === null ? 1 : 0,
                $p->finished_at?->getTimestamp() ?? PHP_INT_MAX,
                -$lastOutSequence,
                $elapsedSeconds,
            ],
        ];
    }

    private function stationLabel(Participant $p, int $totalStations): string
    {
        if ($p->dnf) {
            return 'DNF';
        }

        if ($p->finished_at !== null) {
            return "Station {$totalStations} of {$totalStations}";
        }

        if ($p->race_started_at === null) {
            return "Station 0 of {$totalStations}";
        }

        $open = $p->stationTimes->first(fn ($st) => $st->time_in !== null && $st->time_out === null);

        if ($open !== null) {
            return "Station {$open->station_sequence} of {$totalStations}";
        }

        $lastOut = (int) ($p->stationTimes
            ->filter(fn ($st) => $st->time_out !== null)
            ->max('station_sequence') ?? 0);

        if ($lastOut >= $totalStations) {
            return "Station {$totalStations} of {$totalStations}";
        }

        return "Station {$lastOut} of {$totalStations}";
    }

    private function elapsedSeconds(Participant $p): int
    {
        if ($p->race_started_at === null) {
            return 0;
        }

        $end = $p->finished_at ?? now();

        return max(0, $p->race_started_at->diffInSeconds($end));
    }

    public function formatDuration(int $seconds): string
    {
        $hours = intdiv($seconds, 3600);
        $minutes = intdiv($seconds % 3600, 60);
        $secs = $seconds % 60;

        return sprintf('%02d:%02d:%02d', $hours, $minutes, $secs);
    }
}