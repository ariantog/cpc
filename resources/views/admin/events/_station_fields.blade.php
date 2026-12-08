@php
    $count = (int) old('station_count', $stationCount ?? ($event->stations->count() ?: 8));
    $names = old('station_names', isset($event) ? $event->stations->keyBy('sequence')->map->name->all() : []);
    $readers = old('reader_ids', isset($event) ? $event->stations->keyBy('sequence')->map->reader_id->all() : []);
@endphp

<div class="space-y-4">
    <div>
        <label class="block text-sm font-medium text-gray-700" for="station_count">Number of stations</label>
        <input type="number" name="station_count" id="station_count" min="1" max="32" value="{{ $count }}"
               class="mt-1 block w-32 rounded-md border-gray-300 shadow-sm" data-testid="station-count" />
    </div>

    <div class="space-y-3">
        @for ($i = 1; $i <= $count; $i++)
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 border rounded-md p-3">
                <div>
                    <label class="block text-xs text-gray-500" for="station_name_{{ $i }}">Station {{ $i }} name</label>
                    <input type="text" name="station_names[{{ $i }}]" id="station_name_{{ $i }}"
                           value="{{ $names[$i] ?? "Station {$i}" }}"
                           class="mt-1 w-full rounded-md border-gray-300 shadow-sm" />
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs text-gray-500" for="reader_id_{{ $i }}">Reader ID (station {{ $i }})</label>
                    <input type="text" name="reader_ids[{{ $i }}]" id="reader_id_{{ $i }}" required
                           value="{{ $readers[$i] ?? (string) $i }}"
                           class="mt-1 w-full rounded-md border-gray-300 shadow-sm" />
                </div>
            </div>
        @endfor
    </div>
</div>