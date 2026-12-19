<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Novi termin</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('training-sessions.store') }}" class="bg-white rounded-lg shadow-sm p-6 space-y-4">
                @include('trainingSession._form', ['trainingSession' => null])

                <div class="flex items-center gap-4">
                    <x-primary-button>Sačuvaj</x-primary-button>
                    <a href="{{ route('training-sessions.index') }}" class="text-sm text-gray-600 hover:underline">Odustani</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
