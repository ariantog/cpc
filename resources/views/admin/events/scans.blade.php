<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Scans — {{ $event->name }}</h2>
    </x-slot>

    <div class="max-w-5xl mx-auto px-6 pt-4">
        <a href="{{ route('admin.events.show', $event) }}" class="text-sm text-indigo-600">← Back</a>
    </div>

    <div class="py-8 max-w-5xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow rounded-md overflow-x-auto">
            <table class="w-full text-xs">
                <thead class="bg-gray-50 text-left">
                    <tr>
                        <th class="px-3 py-2">Time</th>
                        <th class="px-3 py-2">Tag</th>
                        <th class="px-3 py-2">Reader</th>
                        <th class="px-3 py-2">Status</th>
                        <th class="px-3 py-2">Detail</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($scans as $scan)
                        <tr class="border-t">
                            <td class="px-3 py-2 whitespace-nowrap">{{ $scan->received_at->format('H:i:s') }}</td>
                            <td class="px-3 py-2 font-mono">{{ $scan->rfid_tag }}</td>
                            <td class="px-3 py-2">{{ $scan->reader_id }}</td>
                            <td class="px-3 py-2">{{ $scan->processing_status->value }}</td>
                            <td class="px-3 py-2 text-gray-500">{{ $scan->processing_detail }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>