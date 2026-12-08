<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GatewayKey;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GatewayKeyController extends Controller
{
    public function index(): View
    {
        $keys = GatewayKey::query()->orderByDesc('id')->get();

        return view('admin.gateway_keys.index', compact('keys'));
    }

    public function create(): View
    {
        return view('admin.gateway_keys.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'allowed_reader_ids' => ['nullable', 'string'],
        ]);

        $plainSecret = GatewayKey::generatePlainSecret();
        $key = new GatewayKey([
            'key_id' => GatewayKey::generateKeyId(),
            'name' => $validated['name'],
            'allowed_reader_ids' => $this->parseReaderIds($validated['allowed_reader_ids'] ?? null),
            'is_active' => true,
        ]);
        $key->setPlainSecret($plainSecret);
        $key->save();

        return redirect()
            ->route('admin.gateway-keys.index')
            ->with('status', 'Gateway key created. Copy the secret now — it will not be shown again.')
            ->with('new_key', [
                'key_id' => $key->key_id,
                'secret' => $plainSecret,
            ]);
    }

    public function destroy(GatewayKey $gatewayKey): RedirectResponse
    {
        $gatewayKey->update(['is_active' => false]);

        return back()->with('status', 'Gateway key deactivated.');
    }

    /**
     * @return list<string>|null
     */
    private function parseReaderIds(?string $input): ?array
    {
        if ($input === null || trim($input) === '') {
            return null;
        }

        $parts = preg_split('/[\s,]+/', trim($input)) ?: [];

        return array_values(array_filter(array_map('strval', $parts)));
    }
}