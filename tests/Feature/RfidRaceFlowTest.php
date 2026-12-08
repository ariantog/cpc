<?php

use App\Enums\EventStatus;
use App\Enums\ScanProcessingStatus;
use App\Models\Event;
use App\Models\EventStation;
use App\Models\GatewayKey;
use App\Models\Participant;
use App\Models\Scan;
use App\Services\RfidSignatureVerifier;
use Illuminate\Support\Carbon;

function signedRfidPost(array $payload, GatewayKey $key): \Illuminate\Testing\TestResponse
{
    $body = json_encode($payload, JSON_THROW_ON_ERROR);
    $timestamp = time();
    $signature = 'v1='.(new RfidSignatureVerifier)->sign($key->plainSecret(), $timestamp, $body);

    return test()->call(
        'POST',
        '/api/rfid/reads',
        [],
        [],
        [],
        [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_ACCEPT' => 'application/json',
            'HTTP_X_RACE_KEY_ID' => $key->key_id,
            'HTTP_X_RACE_TIMESTAMP' => (string) $timestamp,
            'HTTP_X_RACE_SIGNATURE' => $signature,
        ],
        $body,
    );
}

it('rejects unsigned webhook requests', function () {
    $this->postJson('/api/rfid/reads', [
        'reader_id' => '1',
        'tag_id' => 'ABC',
    ])->assertUnauthorized();
});

it('scores a full two-station race via webhooks', function () {
    Carbon::setTestNow('2026-12-08 10:00:00');

    $event = Event::query()->create([
        'name' => 'Hyrox Test',
        'event_date' => '2026-12-08',
        'status' => EventStatus::Live,
    ]);

    EventStation::query()->create(['event_id' => $event->id, 'sequence' => 1, 'name' => 'S1', 'reader_id' => '1']);
    EventStation::query()->create(['event_id' => $event->id, 'sequence' => 2, 'name' => 'S2', 'reader_id' => '2']);

    Participant::query()->create([
        'event_id' => $event->id,
        'display_name' => 'Alex',
        'rfid_tag' => 'TAG001',
    ]);

    $key = new GatewayKey(['key_id' => 'gw_test', 'name' => 'Test', 'is_active' => true]);
    $key->setPlainSecret('test-secret-123');
    $key->save();

    signedRfidPost(['reader_id' => '1', 'tag_id' => 'tag001'], $key)->assertOk();
    Carbon::setTestNow('2026-12-08 10:05:00');
    signedRfidPost(['reader_id' => '1', 'tag_id' => 'TAG001'], $key)->assertOk();
    Carbon::setTestNow('2026-12-08 10:10:00');
    signedRfidPost(['reader_id' => '2', 'tag_id' => 'TAG001'], $key)->assertOk();
    Carbon::setTestNow('2026-12-08 10:15:00');
    signedRfidPost(['reader_id' => '2', 'tag_id' => 'TAG001'], $key)->assertOk();

    $participant = Participant::query()->first();
    expect($participant->race_started_at)->not->toBeNull();
    expect($participant->finished_at)->not->toBeNull();
    expect(Scan::query()->where('processing_status', ScanProcessingStatus::Accepted)->count())->toBe(4);

    $this->getJson('/api/events/'.$event->id.'/leaderboard')
        ->assertOk()
        ->assertJsonPath('rows.0.name', 'Alex')
        ->assertJsonPath('rows.0.time_label', '00:15:00');
});

it('returns unknown tag without failing the webhook', function () {
    $event = Event::query()->create([
        'name' => 'Live',
        'event_date' => '2026-12-08',
        'status' => EventStatus::Live,
    ]);
    EventStation::query()->create(['event_id' => $event->id, 'sequence' => 1, 'name' => 'S1', 'reader_id' => '1']);

    $key = new GatewayKey(['key_id' => 'gw2', 'name' => 'Test', 'is_active' => true]);
    $key->setPlainSecret('secret');
    $key->save();

    signedRfidPost(['reader_id' => '1', 'tag_id' => 'UNKNOWN'], $key)
        ->assertOk()
        ->assertJson(['ok' => true]);

    expect(Scan::query()->first()->processing_status)->toBe(ScanProcessingStatus::UnknownTag);
});