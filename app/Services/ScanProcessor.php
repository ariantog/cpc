<?php

namespace App\Services;

use App\Enums\EventStatus;
use App\Enums\ScanProcessingStatus;
use App\Models\Event;
use App\Models\Participant;
use App\Models\ParticipantStationTime;
use App\Models\Scan;
use Illuminate\Support\Facades\DB;

class ScanProcessor
{
    public function process(Scan $scan): void
    {
        $scan->rfid_tag = Participant::normalizeRfidTag($scan->rfid_tag);

        $liveEvent = Event::query()->where('status', EventStatus::Live)->orderByDesc('id')->first();

        if ($liveEvent === null) {
            $this->mark($scan, ScanProcessingStatus::NoLiveEvent, null, null);

            return;
        }

        $station = $liveEvent->stations()->where('reader_id', (string) $scan->reader_id)->first();

        if ($station === null) {
            $this->mark($scan, ScanProcessingStatus::UnmappedReader, $liveEvent->id, null, 'Reader not configured for this event.');

            return;
        }

        $participant = $liveEvent->participants()
            ->where('rfid_tag', $scan->rfid_tag)
            ->first();

        if ($participant === null) {
            $this->mark($scan, ScanProcessingStatus::UnknownTag, $liveEvent->id, null);

            return;
        }

        if ($participant->dnf || $participant->finished_at !== null) {
            $this->mark($scan, ScanProcessingStatus::Ignored, $liveEvent->id, $participant->id, 'Participant already finished or DNF.');

            return;
        }

        $sequence = (int) $station->sequence;
        $totalStations = (int) $liveEvent->stations()->count();

        DB::transaction(function () use ($scan, $liveEvent, $participant, $sequence, $totalStations) {
            $participant = Participant::query()->lockForUpdate()->findOrFail($participant->id);

            if ($sequence > 1) {
                $previous = ParticipantStationTime::query()
                    ->where('participant_id', $participant->id)
                    ->where('station_sequence', $sequence - 1)
                    ->first();

                if ($previous === null || $previous->time_out === null) {
                    $this->mark($scan, ScanProcessingStatus::OutOfOrder, $liveEvent->id, $participant->id, 'Previous station not completed.');

                    return;
                }
            }

            $stationTime = ParticipantStationTime::query()->firstOrCreate(
                [
                    'participant_id' => $participant->id,
                    'station_sequence' => $sequence,
                ],
                ['time_in' => null, 'time_out' => null],
            );

            $timestamp = $scan->read_at ?? $scan->received_at;

            if ($stationTime->time_in === null) {
                $stationTime->time_in = $timestamp;
                $stationTime->save();

                if ($sequence === 1 && $participant->race_started_at === null) {
                    $participant->race_started_at = $timestamp;
                }

                $participant->current_station_sequence = $sequence;
                $participant->awaiting = 'out';
                $participant->save();

                $this->mark($scan, ScanProcessingStatus::Accepted, $liveEvent->id, $participant->id);

                return;
            }

            if ($stationTime->time_out === null) {
                $stationTime->time_out = $timestamp;
                $stationTime->save();

                if ($sequence >= $totalStations) {
                    $participant->finished_at = $timestamp;
                    $participant->awaiting = null;
                } else {
                    $participant->current_station_sequence = $sequence;
                    $participant->awaiting = 'in';
                }

                $participant->save();

                $this->mark($scan, ScanProcessingStatus::Accepted, $liveEvent->id, $participant->id);

                return;
            }

            $this->mark($scan, ScanProcessingStatus::Ignored, $liveEvent->id, $participant->id, 'Extra scan at station.');
        });
    }

    private function mark(
        Scan $scan,
        ScanProcessingStatus $status,
        ?int $eventId,
        ?int $participantId,
        ?string $detail = null,
    ): void {
        $scan->forceFill([
            'event_id' => $eventId,
            'participant_id' => $participantId,
            'processing_status' => $status->value,
            'processing_detail' => $detail,
        ])->save();
    }
}