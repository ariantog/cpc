<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">RFID gateway keys</h2>
            <a href="{{ route('admin.gateway-keys.create') }}" class="px-4 py-2 bg-gray-800 text-white text-sm rounded-md">New key</a>
        </div>
    </x-slot>

    <div class="py-8 max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-4">
        @if (session('status'))
            <div class="p-4 bg-green-50 text-green-800 rounded-md">{{ session('status') }}</div>
        @endif
        @if (session('new_key'))
            <div class="p-4 bg-amber-50 border border-amber-200 rounded-md text-sm font-mono space-y-1" data-testid="new-gateway-secret">
                <p>Key ID: {{ session('new_key')['key_id'] }}</p>
                <p>Secret: {{ session('new_key')['secret'] }}</p>
            </div>
        @endif

        <div class="bg-white shadow rounded-md divide-y">
            @foreach ($keys as $key)
                <div class="p-4 flex justify-between items-center text-sm">
                    <div>
                        <p class="font-medium">{{ $key->name }}</p>
                        <p class="text-gray-500 font-mono text-xs">{{ $key->key_id }} @if(! $key->is_active) (inactive) @endif</p>
                    </div>
                    @if ($key->is_active)
                        <form method="post" action="{{ route('admin.gateway-keys.destroy', $key) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 text-xs">Deactivate</button>
                        </form>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>