<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">New event</h2>
    </x-slot>

    <div class="py-8 max-w-3xl mx-auto sm:px-6 lg:px-8">
        <form method="post" action="{{ route('admin.events.store') }}" class="bg-white shadow rounded-md p-6 space-y-6">
            @csrf
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">Event name</label>
                <input type="text" name="name" id="name" required value="{{ old('name') }}"
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" data-testid="event-name" />
            </div>
            <div>
                <label for="event_date" class="block text-sm font-medium text-gray-700">Date</label>
                <input type="date" name="event_date" id="event_date" required value="{{ old('event_date') }}"
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" />
            </div>
            @include('admin.events._station_fields', ['stationCount' => (int) old('station_count', 8)])
            <div class="flex justify-end gap-2">
                <a href="{{ route('admin.events.index') }}" class="px-4 py-2 text-sm text-gray-600">Cancel</a>
                <button type="submit" id="save-event" data-testid="save-event" class="px-4 py-2 bg-gray-800 text-white text-sm rounded-md">Create</button>
            </div>
        </form>
    </div>
</x-app-layout>