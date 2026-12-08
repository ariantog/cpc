<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Participant extends Model
{
    protected $fillable = [
        'event_id',
        'display_name',
        'rfid_tag',
        'race_started_at',
        'finished_at',
        'current_station_sequence',
        'awaiting',
        'dnf',
    ];

    protected function casts(): array
    {
        return [
            'race_started_at' => 'datetime',
            'finished_at' => 'datetime',
            'dnf' => 'boolean',
        ];
    }

    public static function normalizeRfidTag(string $tag): string
    {
        return strtoupper(trim($tag));
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function stationTimes(): HasMany
    {
        return $this->hasMany(ParticipantStationTime::class)->orderBy('station_sequence');
    }

    public function scans(): HasMany
    {
        return $this->hasMany(Scan::class);
    }
}