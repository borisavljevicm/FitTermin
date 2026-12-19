<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Izmena termina</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('training-sessions.update', $trainingSession) }}" class="bg-white rounded-lg shadow-sm p-6 space-y-4">
                @method('PUT')
                @include('trainingSession._form')

                <div class="flex items-center gap-4">
                    <x-primary-button>Sačuvaj izmene</x-primary-button>
                    <a href="{{ route('training-sessions.show', $trainingSession) }}" class="text-sm text-gray-600 hover:underline">Odustani</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
