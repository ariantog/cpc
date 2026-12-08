<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Events</h2>
            <a href="{{ route('admin.events.create') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 text-white text-sm rounded-md" data-testid="create-event-link">New event</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('status'))
                <div class="p-4 bg-green-50 text-green-800 rounded-md">{{ session('status') }}</div>
            @endif

            <div class="bg-white shadow rounded-md overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-left">
                        <tr>
                            <th class="px-4 py-3">Name</th>
                            <th class="px-4 py-3">Date</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($events as $event)
                            <tr class="border-t">
                                <td class="px-4 py-3">{{ $event->name }}</td>
                                <td class="px-4 py-3">{{ $event->event_date->format('Y-m-d') }}</td>
                                <td class="px-4 py-3">{{ $event->status->label() }}</td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('admin.events.show', $event) }}" class="text-indigo-600 hover:underline">Manage</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $events->links() }}
        </div>
    </div>
</x-app-layout>