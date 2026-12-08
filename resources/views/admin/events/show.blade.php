<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $event->name }}</h2>
            <a href="{{ route('leaderboard.show', $event) }}" class="text-sm text-indigo-600 hover:underline" target="_blank" rel="noopener">Public board</a>
        </div>
    </x-slot>

    <div class="py-8 max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
        @if (session('status'))
            <div class="p-4 bg-green-50 text-green-800 rounded-md">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="p-4 bg-red-50 text-red-800 rounded-md">{{ $errors->first() }}</div>
        @endif

        <div class="bg-white shadow rounded-md p-6 space-y-4">
            <div class="flex flex-wrap gap-3 items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">{{ $event->event_date->format('M j, Y') }}</p>
                    <p class="font-medium">Status: {{ $event->status->label() }}</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <form method="post" action="{{ route('admin.events.status.registration', $event) }}">@csrf
                        <button type="submit" class="px-3 py-1.5 text-sm border rounded-md">Open registration</button>
                    </form>
                    <form method="post" action="{{ route('admin.events.status.live', $event) }}">@csrf
                        <button type="submit" class="px-3 py-1.5 text-sm bg-green-700 text-white rounded-md" data-testid="go-live">Go live</button>
                    </form>
                    <form method="post" action="{{ route('admin.events.status.finish', $event) }}">@csrf
                        <button type="submit" class="px-3 py-1.5 text-sm bg-gray-800 text-white rounded-md">Finish</button>
                    </form>
                    <a href="{{ route('admin.events.edit', $event) }}" class="px-3 py-1.5 text-sm border rounded-md">Edit</a>
                    <a href="{{ route('admin.events.scans', $event) }}" class="px-3 py-1.5 text-sm border rounded-md">Scans</a>
                </div>
            </div>

            <div>
                <h3 class="font-medium text-gray-900 mb-2">Stations</h3>
                <ul class="text-sm text-gray-600 space-y-1">
                    @foreach ($event->stations as $station)
                        <li>Station {{ $station->sequence }}: {{ $station->name }} (reader {{ $station->reader_id }})</li>
                    @endforeach
                </ul>
            </div>
        </div>

        <div class="bg-white shadow rounded-md p-6">
            <h3 class="font-medium text-gray-900 mb-4">Register participant</h3>
            <form method="post" action="{{ route('admin.events.participants.store', $event) }}" class="grid sm:grid-cols-3 gap-3 items-end">
                @csrf
                <div>
                    <label for="display_name" class="block text-sm text-gray-600">Name</label>
                    <input type="text" name="display_name" id="display_name" required class="mt-1 w-full rounded-md border-gray-300" data-testid="participant-name" />
                </div>
                <div>
                    <label for="rfid_tag" class="block text-sm text-gray-600">RFID tag</label>
                    <input type="text" name="rfid_tag" id="rfid_tag" required class="mt-1 w-full rounded-md border-gray-300" data-testid="participant-rfid" />
                </div>
                <button type="submit" id="register-participant" data-testid="register-participant" class="px-4 py-2 bg-gray-800 text-white text-sm rounded-md">Register</button>
            </form>

            <table class="w-full mt-6 text-sm">
                <thead class="text-left text-gray-500 border-b">
                    <tr>
                        <th class="py-2">Name</th>
                        <th class="py-2">RFID</th>
                        <th class="py-2">Started</th>
                        <th class="py-2"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($event->participants as $participant)
                        <tr class="border-b">
                            <td class="py-2">{{ $participant->display_name }}</td>
                            <td class="py-2 font-mono text-xs">{{ $participant->rfid_tag }}</td>
                            <td class="py-2">{{ $participant->race_started_at?->format('H:i:s') ?? '—' }}</td>
                            <td class="py-2 text-right">
                                <form method="post" action="{{ route('admin.events.participants.destroy', [$event, $participant]) }}" onsubmit="return confirm('Remove?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 text-xs">Remove</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>