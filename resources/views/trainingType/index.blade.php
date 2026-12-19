<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tipovi treninga</h2>
            <a href="{{ route('training-types.create') }}"><x-primary-button type="button">Novi tip</x-primary-button></a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-3">
            @forelse ($trainingTypes as $trainingType)
                <div class="bg-white rounded-lg shadow-sm p-4 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <a href="{{ route('training-types.show', $trainingType) }}" class="text-lg font-semibold text-gray-900 hover:underline">{{ $trainingType->name }}</a>
                        <p class="text-sm text-gray-600">Termina: {{ $trainingType->training_sessions_count }}</p>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('training-types.edit', $trainingType) }}"><x-secondary-button type="button">Izmeni</x-secondary-button></a>
                        <form method="POST" action="{{ route('training-types.destroy', $trainingType) }}" onsubmit="return confirm('Obrisati tip treninga?');">
                            @csrf
                            @method('DELETE')
                            <x-danger-button>Obriši</x-danger-button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-lg shadow-sm p-6 text-center text-gray-500">Nema unetih tipova treninga.</div>
            @endforelse
        </div>
    </div>
</x-app-layout>
