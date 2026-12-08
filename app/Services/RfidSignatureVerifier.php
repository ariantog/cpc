<?php

namespace App\Services;

use App\Models\GatewayKey;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class RfidSignatureVerifier
{
    public function verify(Request $request): GatewayKey
    {
        $config = config('race.webhook');

        $keyId = $request->header($config['key_id_header']);
        $timestamp = $request->header($config['timestamp_header']);
        $signatureHeader = $request->header($config['signature_header']);

        if (! is_string($keyId) || $keyId === ''
            || ! is_string($timestamp) || $timestamp === ''
            || ! is_string($signatureHeader) || $signatureHeader === '') {
            abort(401, 'Missing webhook authentication headers.');
        }

        if (! ctype_digit($timestamp)) {
            abort(401, 'Invalid timestamp.');
        }

        $skew = (int) $config['timestamp_skew_seconds'];
        if (abs(time() - (int) $timestamp) > $skew) {
            abort(401, 'Timestamp outside allowed window.');
        }

        $gatewayKey = GatewayKey::query()
            ->where('key_id', $keyId)
            ->where('is_active', true)
            ->first();

        if ($gatewayKey === null) {
            abort(401, 'Invalid key.');
        }

        $body = $request->getContent();
        $expected = $this->sign($gatewayKey->plainSecret(), (int) $timestamp, $body);

        if (! hash_equals($expected, $this->normalizeSignature($signatureHeader))) {
            abort(401, 'Invalid signature.');
        }

        $nonce = $request->json('nonce');
        $replayKey = 'race_webhook_replay:'.$keyId.':'.($nonce ?? hash('sha256', $timestamp.$body));
        if (! Cache::add($replayKey, 1, now()->addSeconds($skew * 2))) {
            abort(401, 'Replay detected.');
        }

        $readerId = (string) $request->json('reader_id', '');
        if ($readerId !== '' && ! $gatewayKey->allowsReader($readerId)) {
            abort(403, 'Reader not allowed for this key.');
        }

        $gatewayKey->forceFill(['last_used_at' => now()])->save();

        return $gatewayKey;
    }

    public function sign(string $secret, int $timestamp, string $body): string
    {
        $payload = 'v1:'.$timestamp.':'.hash('sha256', $body);

        return hash_hmac('sha256', $payload, $secret);
    }

    private function normalizeSignature(string $header): string
    {
        if (str_starts_with($header, 'v1=')) {
            return substr($header, 3);
        }

        return $header;
    }
}