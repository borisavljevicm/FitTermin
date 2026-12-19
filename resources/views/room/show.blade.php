<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $room->name }}</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg shadow-sm p-6 space-y-4">
                <p><span class="text-gray-500">Kapacitet:</span> {{ $room->capacity }}</p>
                @if ($room->description)
                    <p class="text-gray-700">{{ $room->description }}</p>
                @endif

                <div>
                    <h3 class="font-semibold text-gray-900 mb-2">Poslednji termini u sali</h3>
                    <ul class="divide-y text-sm">
                        @forelse ($room->trainingSessions as $session)
                            <li class="py-2">
                                <a href="{{ route('training-sessions.show', $session) }}" class="hover:underline">
                                    {{ $session->starts_at->format('d.m.Y. H:i') }} – {{ $session->trainingType->name }}
                                </a>
                            </li>
                        @empty
                            <li class="py-2 text-gray-500">Nema termina.</li>
                        @endforelse
                    </ul>
                </div>

                <div class="flex gap-3 pt-2 border-t">
                    <a href="{{ route('rooms.edit', $room) }}"><x-secondary-button type="button">Izmeni</x-secondary-button></a>
                    <a href="{{ route('rooms.index') }}" class="self-center text-sm text-indigo-600 hover:underline">&larr; Nazad na sale</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
