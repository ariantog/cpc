<?php

namespace App\Models;

use App\Enums\ScanProcessingStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Scan extends Model
{
    protected $fillable = [
        'event_id',
        'participant_id',
        'rfid_tag',
        'reader_id',
        'received_at',
        'read_at',
        'payload',
        'processing_status',
        'processing_detail',
        'dedupe_key',
        'gateway_key_id',
    ];

    protected function casts(): array
    {
        return [
            'received_at' => 'datetime',
            'read_at' => 'datetime',
            'payload' => 'array',
            'processing_status' => ScanProcessingStatus::class,
        ];
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function participant(): BelongsTo
    {
        return $this->belongsTo(Participant::class);
    }

    public function gatewayKey(): BelongsTo
    {
        return $this->belongsTo(GatewayKey::class);
    }
}