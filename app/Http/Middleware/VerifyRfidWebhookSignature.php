<?php

namespace App\Http\Middleware;

use App\Services\RfidSignatureVerifier;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyRfidWebhookSignature
{
    public function __construct(private RfidSignatureVerifier $verifier) {}

    public function handle(Request $request, Closure $next): Response
    {
        $gatewayKey = $this->verifier->verify($request);
        $request->attributes->set('gateway_key', $gatewayKey);

        return $next($request);
    }
}