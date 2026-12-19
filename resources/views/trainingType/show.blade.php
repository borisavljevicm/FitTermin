<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $trainingType->name }}</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg shadow-sm p-6 space-y-4">
                @if ($trainingType->description)
                    <p class="text-gray-700">{{ $trainingType->description }}</p>
                @endif
                <p><span class="text-gray-500">Broj termina:</span> {{ $trainingType->training_sessions_count }}</p>

                <div class="flex gap-3 pt-2 border-t">
                    <a href="{{ route('training-types.edit', $trainingType) }}"><x-secondary-button type="button">Izmeni</x-secondary-button></a>
                    <a href="{{ route('training-types.index') }}" class="self-center text-sm text-indigo-600 hover:underline">&larr; Nazad na tipove</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
