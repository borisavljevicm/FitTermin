<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $showPast ? 'Prošli termini (7 dana)' : 'Raspored treninga' }}
            </h2>

            @if (Auth::user()->isTrainer())
                <div class="flex flex-wrap gap-2">
                    @if ($showPast)
                        <a href="{{ route('training-sessions.index') }}" class="text-sm text-indigo-600 hover:underline">Budući termini</a>
                    @else
                        <a href="{{ route('training-sessions.index', ['past' => 1]) }}" class="text-sm text-indigo-600 hover:underline">Prošli termini (7 dana)</a>
                    @endif
                    <a href="{{ route('training-sessions.create') }}">
                        <x-primary-button type="button">Novi termin</x-primary-button>
                    </a>
                </div>
            @endif
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @forelse ($sessionsByDay as $day => $sessions)
                <section>
                    <h3 class="text-sm font-semibold uppercase tracking-wide text-gray-500 mb-2">
                        {{ \Illuminate\Support\Carbon::parse($day)->translatedFormat('l, d.m.Y.') }}
                    </h3>

                    <div class="space-y-3">
                        @foreach ($sessions as $session)
                            <a href="{{ route('training-sessions.show', $session) }}"
                               class="block bg-white rounded-lg shadow-sm p-4 hover:ring-2 hover:ring-indigo-200 transition">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <p class="text-lg font-semibold text-gray-900">{{ $session->trainingType->name }}</p>
                                        <p class="text-sm text-gray-600">
                                            {{ $session->starts_at->format('H:i') }}–{{ $session->ends_at->format('H:i') }}
                                            · {{ $session->room->name }}
                                        </p>
                                        <p class="text-sm text-gray-500">Trener: {{ $session->trainer->name }}</p>
                                    </div>

                                    <div class="text-right shrink-0">
                                        @if ($session->isFull())
                                            <span class="inline-block rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">Popunjeno</span>
                                        @else
                                            <span class="inline-block rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                                Slobodno: {{ $session->availableSpots() }}/{{ $session->capacity }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </section>
            @empty
                <div class="bg-white rounded-lg shadow-sm p-6 text-center text-gray-500">
                    Nema termina za prikaz.
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
