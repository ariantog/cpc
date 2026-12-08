<x-layouts.public :title="$event?->name ?? 'Race leaderboard'">
    <header class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold tracking-tight" data-testid="leaderboard-title">
                {{ $event?->name ?? 'No events yet' }}
            </h1>
            @if ($event)
                <p class="text-slate-400 mt-1">
                    {{ $event->event_date->format('M j, Y') }} · {{ $event->status->label() }}
                </p>
            @endif
        </div>
        <form method="get" action="{{ route('leaderboard.home') }}" class="flex gap-2 items-center">
            <label for="event-select" class="text-sm text-slate-400">Event</label>
            <select id="event-select" name="event" class="rounded-md bg-slate-800 border-slate-700 text-sm" onchange="this.form.submit()">
                @foreach ($events as $ev)
                    <option value="{{ $ev->id }}" @selected($event && $ev->id === $event->id)>{{ $ev->name }}</option>
                @endforeach
            </select>
        </form>
    </header>

    @if (! $event)
        <p class="text-slate-400">An admin can create an event from the dashboard.</p>
    @else
        <div class="overflow-hidden rounded-xl border border-slate-800">
            <table class="w-full text-left" data-testid="leaderboard-table">
                <thead class="bg-slate-900 text-slate-400 text-sm uppercase">
                    <tr>
                        <th class="px-4 py-3">#</th>
                        <th class="px-4 py-3">Racer</th>
                        <th class="px-4 py-3">Progress</th>
                        <th class="px-4 py-3">Time</th>
                    </tr>
                </thead>
                <tbody id="leaderboard-body" class="divide-y divide-slate-800">
                    @forelse ($rows as $index => $row)
                        <tr>
                            <td class="px-4 py-3 text-slate-500">{{ $index + 1 }}</td>
                            <td class="px-4 py-3 font-medium">{{ $row['name'] }}</td>
                            <td class="px-4 py-3">{{ $row['station_label'] }}</td>
                            <td class="px-4 py-3 font-mono tabular-nums">{{ $row['time_label'] }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-slate-500">No participants registered.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif

    @if ($event)
        <script>
            (function () {
                const pollSeconds = {{ (int) $pollSeconds }};
                const url = @json(url('/api/events/'.$event->id.'/leaderboard'));

                function render(rows) {
                    const body = document.getElementById('leaderboard-body');
                    if (!body || !rows.length) return;
                    body.innerHTML = rows.map((row, i) => `
                        <tr>
                            <td class="px-4 py-3 text-slate-500">${i + 1}</td>
                            <td class="px-4 py-3 font-medium">${escapeHtml(row.name)}</td>
                            <td class="px-4 py-3">${escapeHtml(row.station_label)}</td>
                            <td class="px-4 py-3 font-mono tabular-nums">${escapeHtml(row.time_label)}</td>
                        </tr>
                    `).join('');
                }

                function escapeHtml(value) {
                    return String(value)
                        .replaceAll('&', '&amp;')
                        .replaceAll('<', '&lt;')
                        .replaceAll('>', '&gt;')
                        .replaceAll('"', '&quot;');
                }

                async function tick() {
                    try {
                        const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
                        if (!res.ok) return;
                        const data = await res.json();
                        render(data.rows || []);
                    } catch (e) {}
                }

                setInterval(tick, pollSeconds * 1000);
            })();
        </script>
    @endif
</x-layouts.public>