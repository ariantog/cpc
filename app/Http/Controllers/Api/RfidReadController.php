<?php

namespace App\Http\Controllers\Api;

use App\Enums\ScanProcessingStatus;
use App\Http\Controllers\Controller;
use App\Jobs\ProcessRfidScanJob;
use App\Models\GatewayKey;
use App\Models\Participant;
use App\Models\Scan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RfidReadController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'reader_id' => ['required', 'string', 'max:64'],
            'tag_id' => ['required', 'string', 'max:128'],
            'read_at' => ['nullable', 'date'],
            'nonce' => ['nullable', 'string', 'max:128'],
        ]);

        /** @var GatewayKey $gatewayKey */
        $gatewayKey = $request->attributes->get('gateway_key');

        $tag = Participant::normalizeRfidTag($validated['tag_id']);
        $readerId = (string) $validated['reader_id'];
        $dedupeSeconds = (int) config('race.webhook.dedupe_seconds');
        $bucket = (int) floor(now()->getTimestamp() / max(1, $dedupeSeconds));
        $dedupeKey = hash('sha256', implode('|', [$gatewayKey->id, $readerId, $tag, $bucket]));

        if (Scan::query()->where('dedupe_key', $dedupeKey)->exists()) {
            return response()->json([
                'ok' => true,
                'duplicate' => true,
            ]);
        }

        $scan = Scan::query()->create([
            'rfid_tag' => $tag,
            'reader_id' => $readerId,
            'received_at' => now(),
            'read_at' => $validated['read_at'] ?? null,
            'payload' => $request->json()->all(),
            'processing_status' => ScanProcessingStatus::Pending,
            'processing_detail' => 'Queued',
            'dedupe_key' => $dedupeKey,
            'gateway_key_id' => $gatewayKey->id,
        ]);

        ProcessRfidScanJob::dispatch($scan->id);

        return response()->json([
            'ok' => true,
            'scan_id' => $scan->id,
        ]);
    }
}