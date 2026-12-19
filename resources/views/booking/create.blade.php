<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Potvrda rezervacije</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg shadow-sm p-6 space-y-4">
                <p class="text-gray-600">Proverite podatke o terminu i potvrdite rezervaciju.</p>

                <dl class="space-y-2 text-sm">
                    <div class="flex justify-between gap-4">
                        <dt class="text-gray-500">Trening</dt>
                        <dd class="font-medium text-gray-900">{{ $trainingSession->trainingType->name }}</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-gray-500">Vreme</dt>
                        <dd class="font-medium text-gray-900">
                            {{ $trainingSession->starts_at->format('d.m.Y. H:i') }}–{{ $trainingSession->ends_at->format('H:i') }}
                        </dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-gray-500">Sala</dt>
                        <dd class="font-medium text-gray-900">{{ $trainingSession->room->name }}</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-gray-500">Trener</dt>
                        <dd class="font-medium text-gray-900">{{ $trainingSession->trainer->name }}</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-gray-500">Slobodna mesta</dt>
                        <dd class="font-medium text-gray-900">{{ $trainingSession->availableSpots() }}</dd>
                    </div>
                </dl>

                <p class="text-xs text-gray-500">Rezervaciju možete otkazati najkasnije 2 sata pre početka termina.</p>

                <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 pt-2 border-t">
                    <a href="{{ route('training-sessions.show', $trainingSession) }}" class="text-center">
                        <x-secondary-button type="button" class="w-full justify-center">Odustani</x-secondary-button>
                    </a>
                    <form method="POST" action="{{ route('bookings.store') }}">
                        @csrf
                        <input type="hidden" name="training_session_id" value="{{ $trainingSession->id }}">
                        <x-primary-button class="w-full justify-center">Potvrdi</x-primary-button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
