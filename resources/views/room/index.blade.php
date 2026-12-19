<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Sale</h2>
            <a href="{{ route('rooms.create') }}"><x-primary-button type="button">Nova sala</x-primary-button></a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-3">
            @forelse ($rooms as $room)
                <div class="bg-white rounded-lg shadow-sm p-4 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <a href="{{ route('rooms.show', $room) }}" class="text-lg font-semibold text-gray-900 hover:underline">{{ $room->name }}</a>
                        <p class="text-sm text-gray-600">Kapacitet: {{ $room->capacity }} · Termina: {{ $room->training_sessions_count }}</p>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('rooms.edit', $room) }}"><x-secondary-button type="button">Izmeni</x-secondary-button></a>
                        <form method="POST" action="{{ route('rooms.destroy', $room) }}" onsubmit="return confirm('Obrisati salu?');">
                            @csrf
                            @method('DELETE')
                            <x-danger-button>Obriši</x-danger-button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-lg shadow-sm p-6 text-center text-gray-500">Nema unetih sala.</div>
            @endforelse
        </div>
    </div>
</x-app-layout>
