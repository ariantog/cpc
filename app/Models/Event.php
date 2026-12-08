<?php

namespace App\Models;

use App\Enums\EventStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    protected $fillable = [
        'name',
        'event_date',
        'status',
        'timezone',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'status' => EventStatus::class,
        ];
    }

    public function stations(): HasMany
    {
        return $this->hasMany(EventStation::class)->orderBy('sequence');
    }

    public function participants(): HasMany
    {
        return $this->hasMany(Participant::class);
    }

    public function scans(): HasMany
    {
        return $this->hasMany(Scan::class);
    }
}